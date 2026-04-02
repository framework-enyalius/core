<?php

namespace core\model;

use DTOInterface;
use MagicData;
use ProgramacaoException;
use StringUtil;

//microotimização
use function is_int;
use function sizeof;
use function in_array;
use function array_merge;
use function array_diff;
use function explode;
use function func_get_args;
use function property_exists;
use function is_array;
use function is_numeric;



/**
 * A DTO Trait é uma trait que tem por função dar manipular de forma mais adequada
 * e de forma mais transparente todos atributos de um objeto DTO. 
 * 
 * Essa trait implementa muitos comportamentos do DTOInterface. Deixando de forma 
 * transparente a utilização dos objetos de manipulação do banco.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 3.0
 * @package core.model
 */
trait DTOTrait
{
    use MagicData;

    private $ignoreFields = ['id', 'id' . __CLASS__];
    private $table;

    // Snapshot para Dirty Tracking (rastreamento de dados modificados)
    protected $_snapshotData = null;

    private $_id;

    /**
     * Vetor que armazena os erros ao tentar setar dados via métodos 
     * de builder.
     *
     * @var array
     */
    private $_ERROS_BUILDER = [];


    public function getErros()
    {
        return $this->_ERROS_BUILDER;
    }

    /**
     * Utiliza como condição de seleção a chave primária
     *
     * @return mixed - Condição para selecionar um dado unico na tabela
     */
    public function setID($id)
    {
        if (
            !property_exists($this, 'id') &&
            property_exists($this, 'id' . self::DTOClass())
        ) {
            $metodo = 'setId' . self::DTOClass();
            $this->{$metodo}($id);
        } else if (property_exists(self::DTOClass(), 'id')) {
            $this->id = $id;
        } else {
            throw new ProgramacaoException('Você deve implementar o método setID para a classe');
        }
        return $this;
    }



    /**
     * Retorna o valor do ID do objeto 
     *
     * @return mixed - valor da chave primaria 
     */
    public function getID()
    {
        if (!property_exists($this, 'id')) {
            $metodo = 'getId' . self::DTOClass();
            return $this->{$metodo}();
        }
        return $this->id;
    }

    public function clearID()
    {
        if (!property_exists($this, 'id')) {
            $propriedade = 'id' . self::DTOClass();
            $this->$propriedade = 0;
        } else {
            $this->id = null;
        }
        return $this;
    }

    public static function getAtributes()
    {
        $colunas = [];
        $classe = __CLASS__;
        $obj = new $classe();
        $ignore = array_merge($obj->ignoreFields, ['table', 'ignoreFields', 'isValid']);
        foreach (get_object_vars($obj) as $key => $value) {
            if (!in_array($key, $ignore) && $key[0] != '_') {
                $colunas[] = $key;
            }
        }
        return $colunas;
    }

    /**
     * Retorna o valor da variável $tabela
     *
     * @return string - Tabela do SGBD
     */
    public function getTable()
    {
        return $this->table;
    }

    /**
     * Retorna o nome da tabela no SGBD de forma estática
     *
     * @return string - Tabela do SGBD
     */
    public static function table()
    {
        $classe = __CLASS__;
        $obj = new $classe();
        return $obj->getTable();
    }

    /**
     * Adiciona em tempo de execução um campo para ser ignorado. 
     * 
     * @param string $field nome do campo a ser ignorado
     */
    public function ignoreField($fields)
    {
        $args = func_get_args();
        if (is_array($fields)) {
            $this->ignoreFields = array_merge($this->ignoreFields, $fields);
        } else if (sizeof($args) > 1) {
            foreach ($args as $field) {
                $this->ignoreFields[] = $field;
            }
        } else {
            $this->ignoreFields[] = $fields;
        }
    }

    /**
     * Campos que deverão ser removidos do vetor de campos ignorados
     * 
     * @param ...mixed $values
     */
    public function removeIgnored()
    {
        $args = func_get_args();//Pega todo os argumentos passados para a função
        $fields = [];

        foreach ($args as $field) {
            if (is_array($field)) {
                $fields = array_merge($fields, $field);
            } else {
                $pieces = explode(',', $field);
                if (sizeof($pieces) > 1) {
                    $fields = array_merge($fields, $pieces);
                } else {
                    $fields[] = $field;
                }
            }
        }

        $this->ignoreFields = array_diff($this->ignoreFields, $fields);
    }

    /**
     * Campos que deverão ser removidos do vetor de campos ignorados
     * 
     * @param mixed $values
     * @deprecated 2.0 - use removeIgnored
     */
    public function considereField($values)
    {
        $this->removeIgnored($values);
    }

    /**
     *  Método que realiza um lazyLoad de um ou vários objetos
     * 
     * @param mixed $classe - Classe ou objeto 
     * @param mixed $condicao - Restricao do lazyLoad
     */
    public function lazyLoad($classe, $condicao, $order = false, $limit = false, $key = false)
    {
        $var = '_' . $classe;
        if (!isset($this->{$var})) {
            $this->{$var} = null;
        }

        if (is_null($this->{$var})) {
            $daoName = $classe . 'DAO';
            $dao = new $daoName();
            $cond = is_numeric($condicao) ? $dao->getColunmID() . ' = ' . $condicao : $condicao;
            $lista = $dao->getList($cond, $order, $limit, key: $key);
            if (sizeof($lista) == 1) {
                $this->{$var} = $lista[0];
            } else {
                $this->{$var} = $lista;
            }
        }
        return $this->{$var};
    }


    /**
     * Alias para manter a retrocompantibilidade
     *
     * @return array
     */
    public function getArrayJSON()
    {
        return $this->jsonSerialize();
    }

    /**
     * Método padrão para serializar um objeto em JSON 
     * basta implementa a interface na classe
     *
     * @return []
     */
    public function jsonSerialize(): mixed
    {
        $data = [
            'id' => $this->getID()
        ];

        foreach ($this as $prop => $value) {
            if ($this->verificaCampo($prop, $value, false)) {
                $data[$prop] = $value;
            }
        }
        return $data;
    }

    /**  
     * Método que recebe o array de dados do banco e popula. 
     * O objeto sera preenchido com apenas os dados do array.
     * 
     * O padrão do banco atributo_composto é mapeado para atributoComposto
     * Caso tiver dados a mais o objeto armazenará pois os DTOs tem a flexibilidade de receber mais dados
     * 
     * Se passar um array de colunas ele irá preencher apenas essas colunas (filtro para segurança ou performance)
     *
     * @param array $array
     * @param array $filtro = null
     * @return self
     */
    public static function builderData($array, $filtro = null)
    {
        $classe = __CLASS__;
        $obj = new $classe();
        $obj->setDatabaseArray($array, $filtro);
        return $obj;
    }

    /**
     * Método que recebe o array de dados do banco e popula. 
     * O objeto sera preenchido com apenas os dados do array.
     * 
     * O padrão do banco atributo_composto é mapeado para atributoComposto (caso ex)
     * 
     * Se passar um array de colunas ele irá preencher apenas essas 
     * colunas (filtro para segurança ou performance)
     * 
     * ATENÇÃO: Esse método apenas copia os dados do array para o objeto 
     * não deve ser usado pelo frontend apenas pelo backend (banco de dados)
     * para o frontend
     * 
     *
     * @param array $array - resultado do banco
     * @param array $filtro = null 
     */
    public function setDatabaseArray($array, $filtro = null)
    {
        if ($filtro) {
            foreach ($filtro as $key => $colunm) {
                if (!is_int($key)) {
                    $this->{$key} = $array[$colunm];
                } else {
                    $this->atribuiAtributo($colunm, $array[$colunm]);
                }
            }
        } else {
            foreach ($array as $attr => $value) {
                if (is_int($attr)) {
                    continue;
                }
                $this->atribuiAtributo($attr, $value);
            }
        }
        $this->takeSnapshot();
    }

    /**
     * Tira uma "fotografia" do estado atual do objeto após ser carregado do banco.
     * Necessário para o Dirty Tracking (Apenas montar UPDATE das colunas modificadas).
     */
    public function takeSnapshot()
    {
        $this->_snapshotData = $this->getDataArray();
    }

    private function atribuiAtributo($atributo, $valor)
    {
        $atributo = StringUtil::toCamelCase($atributo);
        if (property_exists($this, $atributo)) {
            $this->{$atributo} = $valor;
        }
    }

    /**
     * Alias para getDataArray
     * 
     * @deprecated 1.2.0 use getDataArray
     * @return array
     */
    public function getArrayDados()
    {
        return $this->getDataArray();
    }

    /**
     * Retorna um array com o formato 
     *     "campo_tabela" => "valor" 
     * 
     * para inserir no banco
     * 
     * @return array - Array de dados para inserir 
     */
    public function getDataArray($ignoreID = true)
    {
        $campos = [];
        $mapa = self::DAO()->getColunms();
        foreach ($this as $chave => $valor) {
            if ($this->verificaCampo($chave, $valor)) {
                $indice = isset($mapa[$chave]) ? $mapa[$chave] : StringUtil::underscoreNumber($chave);
                //Se for false o banco não faz conversão automatica 
                // de vazio para false por isso é necessário enviar um 0
                $campos[$indice] = $this->valorFinal($valor);
            }
        }
        return $campos;
    }

    /**
     * Retorna um array com o formato 
     *     "campo_tabela" => "valor" 
     * 
     * para atualizar tupla em uma tabela no banco
     * 
     * @return array - Array de dados para atualizar 
     */
    public function getUpdateArray()
    {
        $campos = $this->getDataArray();

        // Se temos um snapshot (objeto veio do banco), apenas fazemos um diff
        if (is_array($this->_snapshotData)) {
            $updatedCampos = [];
            foreach ($campos as $indice => $valor) {
                // Compara estritamento porque getDataArray já formata ambos os dados com valorFinal()
                if (!array_key_exists($indice, $this->_snapshotData) || $this->_snapshotData[$indice] !== $valor) {
                    $updatedCampos[$indice] = $valor;
                }
            }
            return $updatedCampos;
        }

        // Se objeto criado em memória sem select anterior: 
        // Filtro combinando Watcher (modificados magicamente) E campos não-nulos (setters explícitos)

        $updatedCampos = [];
        $temModificados = property_exists($this, '_modifiedFields') && is_array($this->_modifiedFields) && !empty($this->_modifiedFields);
        $mapa = self::DAO()->getColunms();

        foreach ($campos as $indice => $valor) {
            // Tenta achar a propriedade que gerou esta coluna
            $propName = array_search($indice, $mapa);
            if (!$propName) {
                $propName = \StringUtil::toCamelCase($indice);
            }

            $foiModificadoMagicamente = $temModificados && isset($this->_modifiedFields[$propName]);

            // Adiciona se foi modificado ou se contém valor (não nulo)
            if ($foiModificadoMagicamente || $valor !== null) {
                $updatedCampos[$indice] = $valor;
            }
        }

        return $updatedCampos;
    }

    private function valorFinal($valor)
    {
        if ($valor === false) {
            return 0;
        } else if (!is_int($valor) && empty($valor)) {
            $valor = null;
        }
        return $valor;
    }



    /**
     * Popula o objeto recebendo um array no formato "campo" => "valor".
     * 
     * Este método é responsável APENAS por popular os dados no objeto,
     * convertendo automaticamente de snake_case para camelCase.
     * 
     * IMPORTANTE: Este método NÃO valida regras de negócio.
     * Para validação, use o método validar() explicitamente antes de salvar.
     * 
     * Setters customizados podem retornar false para indicar erro de tipo/formato,
     * mas validações de negócio (obrigatoriedade, ranges, etc) devem estar em validar().
     *
     * @param array $array - Array associativo com os dados a serem populados
     * @return int - Número de campos que falharam ao setar (erro de tipo/formato)
     */
    public function setArrayDados(array $array)
    {
        $erros = 0;
        foreach ($array as $campo => $valor) {
            $campo = StringUtil::toCamelCase($campo);
            // Verifica se a propriedade existe no objeto
            if (property_exists($this, $campo)) {
                // Converte para camelCase e chama o setter (mágico ou customizado)
                $metodoCamel = 'set' . ucfirst(StringUtil::toCamelCase($campo));

                // Se o setter retornar false, conta como erro de formato
                if ($this->{$metodoCamel}($this->trataValor($valor)) === false) {
                    $erros++;
                }
                continue;
            }
        }
        return $erros;
    }

    /**
     * Validação de regras de negócio do objeto.
     * 
     * Este método deve ser sobrescrito pelas classes concretas para implementar
     * validações específicas como:
     * - Campos obrigatórios
     * - Ranges de valores
     * - Formatos específicos
     * - Regras de negócio complexas
     * 
     * Erros devem ser adicionados ao array global $GLOBALS['ERROS'].
     * 
     * @return bool - true se válido, false se houver erros de validação
     */
    public function validar()
    {
        return true;
    }

    /**
     * Retorna apenas um objeto da classe Repassada
     * 
     * @param int $id
     * @return DTOInterface|mixed
     */
    public static function getOne($id)
    {
        return self::DAO()->getById($id);
    }

    public static function getById($id)
    {
        return self::getOne($id);
    }

    /**
     * Retorna apenas um objeto da classe Repassada
     * 
     * @param string $condition
     * @return DTOInterface | mixed
     */
    public static function getOneByCondition($condition)
    {
        return self::DAO()->getOneByCondition($condition);
    }

    /**
     * Método que atualiza ou salva o objeto 
     * 
     * @param bool $transaction - false - Permite 
     */
    public function save($transaction = false)
    {
        $dao = self::DAO();
        //Somente utiliza o saveWithId caso for uma inserção se for update pula essa parte
        if ($transaction && empty($this->getID())) {
            return $dao->saveWithId($this);
        }
        return $dao->save($this);
    }

    public function create()
    {
        return self::DAO()->create($this);
    }

    /**
     * Carrega dados da linha da tabela para um objeto em especifico.
     * 
     * @param int $id
     */
    public function load($id)
    {
        $obj = self::getOne($this->getID());
        foreach ($this as $chave => $valor) {
            $this->{$chave} = $obj->{$chave};
        }
    }

    public function delete()
    {
        return self::DAO()->delete($this);
    }

    /**
     * Retorna uma lista de todos os objetos da tabela
     * 
     * A condição deve ser usada para restrições do sistema (ex.  apenas objetos de um id_user específico)
     * para listas complexas usar o getList
     * 
     * @param mixed $condition
     * @return []
     */
    public static function getAll($condition = false, $order = false)
    {
        return self::DAO()->getList($condition, $order);
    }

    /**
     * Forma de acesso estático ao método getList da classe DAO.
     * Método mais completo que permite ordenação e limit.
     *
     *
     * @param mixed $condition
     * @param string [$order] Se informado aplica a ordenação do argumento
     * @param string [$limit] Se informado aplica o limite do argumento
     * @param string [$key] Se informado utiliza o campo como chave do array de retorno
     * @return []
     */
    public static function getList($condition = false, $order = false, $limit = false, $key = false)
    {
        return self::DAO()->getList($condition, $order, $limit, key: $key);
    }

    /**
     * Retorna um mapa (id =>Objeto) de todos os objetos que atendem uma condição
     * 
     * @param \Prepared | string - $condition
     * @return array
     */
    public static function getMap($condition = false, $order = false)
    {
        return self::DAO()->getListWithID($condition, $order);
    }

    /**
     * Retorna um mapa (id =>valor) de todos os objetos que atendem uma condição
     * 
     * @param string $label nome da coluna que servirá como label
     * @param \Prepared | string $condition
     * @param string $order
     * @return mixed
     */
    public static function getSimpleMap($label, $condition = false, $order = false)
    {
        $dao = self::DAO();
        $table = $dao->getTable();
        $query = $dao->queryTable($table, '*', $condition, $order);
        return $dao->getMapaSimplesDados($query, $dao->getColunmID(), $label);
    }

    /**
     * Recebe valores através de variável valor e caso necessário
     * faz o parser dos objetos como o caso de objetos geográficos ou arquivos.
     * 
     * @param mixed $valor
     * @return mixed pode ser o próprio valor ou um objeto.
     */
    private function trataValor($valor)
    {
        if (is_string($valor) && strpos($valor, 'POINT(') !== false) {
            return new \Point($valor);
        }
        if ($valor === '') {
            return null;
        }
        return $valor;
    }

    /**
     * Verifica se o parametro do objeto vai ser usado para o 
     * mapeamento objeto relacional. 
     *       
     * @param string $chave
     * @param mixed $valor
     * @return boolean
     */
    private function verificaCampo($chave, $valor, $ignoreCheck = true)
    {
        //TODO Fazer teste de performance memória x processamento (Aqui se deu preferencia por processamento). 
        //Ver de jogar para cima já que vai fazer o teste 
        return (($chave != 'isValid') &&
            ($chave != 'table') &&
            ($chave != 'ignoreFields') &&
            ($chave[0] != '_') &&
            !is_array($valor) &&
            ($ignoreCheck ? !in_array($chave, $this->ignoreFields) : true)
        );
    }

    /**
     * Retorna o nome da classe DTO para usar o respectivo DAO.
     * 
     * @return string
     */
    private static function DTOClass(): string
    {
        $class = __CLASS__;
        if (strrpos($class, '\\') !== false) {
            $class = substr(__CLASS__, strrpos(__CLASS__, '\\') + 1);
        }
        return $class;
    }

    /**
     * Método padrão que imprime objetos DTO
     * 
     * Formato JSON
     */
    public function __toString()
    {
        $string = '{';
        foreach ($this as $campo => $valor) {
            if ($this->verificaCampo($campo, $valor)) {
                $string .= '"' . $campo . '" => "' . $valor . '", ';
            }
        }
        return $string . '}';
    }


    /**
     * Retorna o nome da classe DTO para usar o respectivo DAO.
     * 
     * @return \AbstractDao
     */
    public static function DAO()
    {
        $classe = self::DTOClass() . 'DAO';
        return new $classe();
    }
}
