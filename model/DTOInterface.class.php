<?php
/**
 * A Interface DTO determina quais métodos precisam ser implementados 
 * em um objeto para se comportar como DTO.
 * 
 * Muitos métodos estão implementados na Trait DTOTrait que é recomendada 
 * ser usada em todos os DTOs.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package core.model
 */
interface DTOInterface
{

    /**
     * Método que retorna o ID do banco daquele objeto em especifico.
     *
     * @return int|mixed
     */
    public function getID();

    public function setID($id);

    /**
     * Método que retorna o nome da tabela no banco de dados.
     * 
     */
    public function getTable();//Talvez deixe de existir na versão 5

    /**
     * Retorna uma string com uma condição para selecionar um item para ser usado 
     * em chaves primárias compostas.
     * 
     * @return string condição para ser executada no banco e identificar um objeto
     */
    public function getCondition();

    /**
     * Método que retorna um array para o objeto Table.
     * 
     * Isso vai mudar em algum momento em todos os sistemas.
     * 
     * @return array dados que serão exibidos na tabela 
     */
    public function getArrayJson();

    public function getUpdateArray();

    public function getDataArray();

    /** @return bool */
    public function create();

    /** @return bool */
    public function save($transaction = false);

    /** @return bool */
    public function delete();

    public function setDatabaseArray(array $dados); //Seta os dados a partir de um array do banco de dados (recomendado para fontes seguras)

    public function setArrayDados(array $dados); //Seta os dados a partir de um array do frontend (recomendado para fontes não seguras)

    /** @return bool */
    public function validar(); //Valida os dados do objeto (regras de negócio)
}
