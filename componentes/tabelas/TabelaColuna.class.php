<?php

/**
 * Classe que constrói as colunas que serão utilizadas em uma tabela de componente
 * do sistema.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version  1.0.0 10/11/2013
 */
class TabelaColuna
{

    private $label;
    private $nomeColunaBD;
    private $largura;
    private $alinhamento;
    private $ordenavel;
    private $visivel;
    private $buscaTipo;
    private $busca;
    private $congelada;
    private $template = null;
    private $formatter = null;

    /**
     * Permite controlar se pode modificar o comportamento padrão ou não de propriedades e templates pelo tipo.
     *
     * @var array
     */
    private $modificado = [];

    /**
     * Construtor da classe que cria as colunas do componente de tabela do Enyalius
     *
     * @param string $label - nome da coluna
     * @param string $id - identificador da coluna
     */
    public function __construct($label, $id)
    {
        $this->label = $label;
        $this->nomeColunaBD = $id;
        $this->largura = '60';
        $this->alinhamento = 'left';
        $this->ordenavel = true;
        $this->visivel = true;
        $this->buscaTipo = false;
        $this->busca = false;
        $this->congelada = false;
    }

    /**
     * Retorna o nome da coluna.
     *
     * @return string
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * Altera o nome da coluna
     *
     * @param string $label
     * @return void
     */
    public function setLabel($label)
    {
        $this->label = $label;
    }

    /**
     * Retorna o nome da coluna no Banco de Dados
     *
     * @return string
     */
    public function getNome()
    {
        return $this->nomeColunaBD;
    }

    /**
     * Método que seta o nome da coluna na consulta do banco de dados
     *
     * @param string $nome
     */
    public function setNome($nome)
    {
        $this->nomeColunaBD = $nome;
    }

    /**
     * Retorna a largura da coluna da Tabela
     *
     * @return int
     */
    public function getLargura()
    {
        return $this->largura;
    }

    /**
     * Seta manualmente o tamanho da coluna. Se a tabela for relativa ao tamanho
     * da tela esse método ajusta para ter colunas maiores ou menores.
     *
     * @param int $largura
     */
    public function setLargura($largura)
    {
        if (is_int($largura)) {
            $this->largura = $largura;
        } else {
            if (intval($largura) > 0) {
                $this->largura = intval(0);
            } else {
                $this->largura = 60;
                echo 'NOTICE: Verifique a largura da coluna ' . $this->label;
            }
        }
    }

    /**
     * Método que gera um link para todos os itens da coluna
     *
     * @param string $link Url base para todas as colunas
     */
    public function addLink($link)
    {
        $this->setFormatter('EnyLinkBuilder', 'baseLinkUrl: "' . $link . '"');
    }

    /**
     *
     * @param string $nomeFuncao
     * @param string $options
     */
    public function setFormatter($nomeFuncao, $options = null)
    {
        $this->formatter = [];
        $this->formatter['nomeFuncao'] = $nomeFuncao;
        if ($options) {
            if (is_array($options)) {
                $data = '';
                foreach ($options as $param => $value) {
                    $data .= '"' . $param . '":"' . $value . '",';
                }
                $this->formatter['options'] = '{' . rtrim($data, ',') . '}';
            } else {
                $this->formatter['options'] = '{' . $options . '}';
            }
        }
    }

    private function getFormatter()
    {
        if (is_null($this->formatter)) {
            return '';
        }
        $retorno = 'formatter: "' . $this->formatter['nomeFuncao'] . '",';
        if (isset($this->formatter['options'])) {
            $retorno .= 'options: ' . $this->formatter['options'] . ',';
        }
        //echo $retorno;
        return $retorno;
    }

    /**
     * Recupera o alinhamento do conteúdo na coluna
     *
     * @return mixed alinhamento
     */
    public function getAlinhamento()
    {
        return $this->alinhamento;
    }

    public function setAlinhamento($alinhamento)
    {
        if ($alinhamento == 'left' || $alinhamento == 'right' || $alinhamento == 'center' || $alinhamento == 'justify') {
            $this->alinhamento = $alinhamento;
            $this->modificado['alinhamento'] = 1;
        } else {
            throw new ProgramacaoException('Alinhamento de coluna inválido');
        }
    }

    /**
     * Retorna o valor do campo se ordenavel
     *
     * @return string retorno para o javascript
     */
    public function getOrdenavel()
    {
        if ($this->ordenavel) {
            return 'true';
        } else {
            return 'false';
        }
    }

    /**
     * Determina se o campo é ordenavel ou não
     *
     * @param bool $ordenavel
     */
    public function setOrdenavel($ordenavel)
    {
        $this->ordenavel = $ordenavel;
    }

    /**
     * Retorna o valor do campo se congelada
     *
     * @return string retorno para o javascript
     */
    public function getCongelada()
    {
        if ($this->congelada) {
            return 'true';
        } else {
            return 'false';
        }
    }

    /**
     * Método que determina se o campo é congelada ou não
     *
     * @param bool $congelada
     */
    public function setCongelada($congelada)
    {
        $this->congelada = $congelada;
    }

    public function getVisivel()
    {
        if (!$this->visivel) {
            return 'true';
        } else {
            return 'false';
        }
    }

    public function setVisivel($visivel)
    {
        $this->visivel = $visivel;
    }

    /**
     * Retorna o valor da variável buscaTipo
     *
     * @return string - Valor da variável buscaTipo
     */
    public function getBuscaTipo()
    {
        return $this->buscaTipo;
    }

    /**
     * Método que seta o valor da variável buscaTipo
     *
     * @param string $buscaTipo - Valor da variável buscaTipo
     */
    public function setBuscaTipo($buscaTipo)
    {
        $tipo = trim($buscaTipo);
        $this->buscaTipo = $tipo;
        $this->busca = true;
        $key = StringUtil::toCamelCase($this->nomeColunaBD);
        $_SESSION['coluna' . $key] = [$this->nomeColunaBD, $tipo];
        $this->modificaPorTipo($buscaTipo);
        return true;
    }

    /**
     *
     * @param string $tipo
     */
    private function modificaPorTipo($tipo)
    {
        if ($tipo == 'integer') {
            if (!isset($this->modificado['alinhamento'])) {
                $this->alinhamento = 'center';
            }
        }
        if ($tipo == 'boolean') {
            if (!isset($this->modificado['template'])) {
                $this->template = 'booleanCheckbox';
            }
            if (!isset($this->modificado['alinhamento'])) {
                $this->alinhamento = 'center';
            }
        }
    }

    /**
     * Retorna o valor da variável busca
     *
     * @return string - Valor da variável busca
     */
    public function getBusca()
    {
        if ($this->busca) {
            return 'true';
        } else {
            return 'false';
        }
    }

    /**
     * Seta o valor da variável busca
     *
     * @param string $busca - Valor da variável busca
     */
    public function setBusca($busca)
    {
        $this->busca = $busca;
        return true;
    }

    private function getTemplate()
    {
        if (is_null($this->template)) {
            return '';
        }
        return 'template: "' . $this->template . '",';
    }

    /**
     * Gera o Código fonte para ser adicionado no JS
     *
     * @return string
     */
    public function __toString()
    {
        $string = 'display: "' . $this->label . '", ';
        $string .= 'name: "' . StringUtil::toCamelCase($this->nomeColunaBD) . '", ';
        $string .= 'id: "' . $this->nomeColunaBD . '", ';
        $string .= 'width: ' . $this->largura . ', fixed: true, ';
        $string .= 'align: "' . $this->alinhamento . '", ';
        $string .= $this->getTemplate();
        $string .= $this->getFormatter();

        if ($this->busca) {
            $string .= 'search: ' . $this->getBusca() . ', ';
            $string .= 'searchrules: {}, ';
        }
        $string .= 'sortable: ' . $this->getOrdenavel() . ', ';
        $string .= 'hide: ' . $this->getVisivel();
        if ($this->congelada) {
            $string .= ', frozen: true';
        }
        return $string;
    }

}
