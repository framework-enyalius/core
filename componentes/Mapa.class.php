<?php


/**
 * A classe Mapa permite que seja adicionado o componente mapa em uma página.
 * 
 * Essa classe carrega os componentes do OpenLayers para o controlador e depois
 * o Visualizador.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @package controlador.componentes
 * @version 10/11/2013
 */
class Mapa extends Componente{
    
    private $proj4JS;
    private $idMapa;
    private static $adicionado = false;
    private $visualizador;
    
    
    /**
     * 
     * @param String $idMaoa Id do componente HTML do mapa
     * @param Boolean $proJS Se irá usar a biblioteca proj4JS - Padrão não utilizar 
     */
    public function __construct($idMapa, $proj4JS = false){
        $this->proj4JS = $proj4JS;
        $this->idMapa = $idMapa;
    }
    
    public function add()
    {
        $this->adicionaComponente($this->view);
    }
    
    /**
     * 
     * @param \Visualizador $visualizador
     * @throws ProgramacaoException
     */
    public function adicionaComponente(\AbstractView $visualizador) {
        if(self::$adicionado){
            throw new ProgramacaoException("Atualmente não é permitido adicionar mais de"
                    . " um mapa por página.");
        }
        self::$adicionado = true;
        
        $visualizador->addTemplate(CORE . 'view/templates/componentes/mapa/mapa');
        $visualizador->attValue('ID_MAPA', $this->idMapa);
        
        //$visualizador->addJquery();
        $visualizador->addLibCSS('componentes/mapa/mapa');
        $visualizador->CDN()->add('openlayers');
        $visualizador->CDN()->add('googlemaps');
        $visualizador->addLibJS('componentes/mapa/main');
        $visualizador->addSelfScript('idMapa = "' . $this->idMapa . '";', true);
        
        if($this->proj4JS){
            $visualizador->addLibJavaScript('componentes/maps/proj4js/proj4js-combined');
        }
    }
    
    /**
     * 
     * @throws ProgramacaoException();
     */
    public function iniciarMapa(){
        if(self::$adicionado){
            $this->visualizador->addScriptInterno('var mapa = new Mapa(idMapa);', true);
            $this->visualizador->addScriptInterno('mapa.iniciaMapa()', true);
        }else{
            throw new ProgramacaoException('É necessário adicionar o componente antes de iniciar o mapa');
        }
    }

}

