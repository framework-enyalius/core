<?php

/**
 * A classe Modal permite adicionar um componente default de modal.
 * Para ativar ele basta adicionar a classe "linkModal" a um link
 *
 * Ex: <a href="conteudoModal.html" class="linkModal">
 *
 * Para sistemas que forem usar recomenda-se carregar por padrão o componente.
 * O mesmo tem um baixo overread por possuir um pequeno script e um pequeno TPL.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @package core.componentes
 * @version 1.0.0 13/06/2021
 */
class Modal extends Componente
{

    protected static $adicionado = false;
    private static $cont = 0;
    private $id;
    private $confs = [];

    private $defaultClassLink = 'linkModal';
    private $tipo = 'AJAX';
    private $titulo = 'Sempre é bom saber mais!';
    private $labelButtonDismiss = 'Ok! Entendi!';

    public function __construct($id = 'modalGeral')
    {
        $this->id = $id;
    }

    public function getObjectConf()
    {
        $conf = new stdClass();
        $conf->id = $this->id;
        $conf->tipo = $this->tipo;
        $conf->titulo = $this->titulo;
        $conf->labelButtonDismiss = $this->labelButtonDismiss;
        $conf->classLink = $this->defaultClassLink;

        return $conf;
    }

    /**
     * Adicionar o componente na página
     *
     * @return void
     */
    public function add()
    {
        if (!self::$adicionado) {

            self::$adicionado = true;
            $this->view->addTemplate(CORE . 'view/templates/componentes/modal/modal');
            $this->view->addLibJS('componentes/modal/main');

            $this->view->addSelfScript('var enyModal = {};', true);
        }
        $this->view->addSelfScript('enyModal.' . $this->id . ' =  new Eny.Modal( ' . json_encode($this->getObjectConf()) . ');', true);
        self::$cont++;
    }

    /**
     * Set the value of defaultClassLink
     *
     * @return  self
     */
    public function setDefaultClassLink($defaultClassLink)
    {
        $this->defaultClassLink = $defaultClassLink;
        return $this;
    }

    /**
     * Set the value of titulo
     *
     * @return  self
     */
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
        return $this;
    }

    

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Set the value of labelButtonDismiss
     *
     * @return  self
     */ 
    public function setLabelButtonDismiss($labelButtonDismiss)
    {
        $this->labelButtonDismiss = $labelButtonDismiss;
        return $this;
    }
}
