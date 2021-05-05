<?php

/**
 * A classe HTMLEditor permite que seja adicionado o componente Froala em textAreas
 * tornando em um poderoso editor WYSIWYG HTML
 * 
 * Mais informações em https://www.summernote.org
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @package core.componentes
 * @version 1.0.0 10/12/2019
 */
class HTMLEditor extends Componente
{

    protected static $adicionado = false;
    private static $cont = 0;
    private $id;
    private $confs = [];

    public function __construct($id)
    {
        $this->id = $id;
        $this->confs = ['toolbar' => [
          ["style", []],                                        //0
          ["font", ["bold", "underline", "italic", "clear"]],   //1
          ["color", ["color"]],                                 //2
          ["para", ["ul", "ol", "paragraph"]],                  //3
          ["table", []],                                        //4
          ["insert", ["link"]],                                 //5
          ["view", ["help"]]                                    //6
        ]];
    }

    public function addVideo()
    {
        
    }

    /**
     * Adiciona configuração própria para o elemento
     *
     * @param array $obj Objeto de configuração para o editor/Summernote
     * @return void
     */
    public function setConf($obj)
    {
        $this->confs = $obj;
    }

    /**
     * Adicionar o componente na página
     *
     * @return void
     */
    public function add()
    {
        if (!self::$adicionado) {
            $this->view->addLibJS('summernote-bs4.min', '/vendor/summernote/dist/');
            $this->view->addAbsoluteCSS('/vendor/summernote/dist/summernote-bs4.min.css');

            self::$adicionado = true;
            $this->view->addSelfScript('var editor = new Array();', true);
        }
        $this->view->addSelfScript('editor[' . self::$cont . '] =   $(("' . $this->id . '")).summernote( ' . json_encode($this->confs) . ');', true);
        self::$cont++;
    }

}
