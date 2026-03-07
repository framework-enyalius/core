<?php

namespace core\view;

/**
 * Classe que gerencia as bibliotecas com suporte a CDN e as carrega diretamente 
 * para auxiliar no desempenho.
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0.0
 * @package core.view
 */
class CDNManager
{

    private $css = [];
    private $js = [];
    private $json = false;
    private $libVerify = [];
    private $offline = false;
    /** @var AbstractView */
    private $view;

    public function __construct(AbstractView $view = null)
    {
        $this->view = $view;
        if (defined('OFFLINE')) {
            $this->offline = OFFLINE;
        }
    }

    public function build($file = null)
    {
        if ($file == null) {
            $file = $this->defineCaminho();
        }
        $this->json = json_decode(file_get_contents($file), true);
        $this->js = [];
        $this->css = [];
        $this->libVerify = [];
    }

    public function getCSS()
    {
        return $this->css;
    }

    public function getJs()
    {
        return $this->js;
    }
    
    /**
     * Método que adiciona um endereço CDN ao gerenciador para ser usado no carregamento. 
     *
     * @param [type] $extra - Endereço CDN. 
     * @param string $type
     * @return void
     */
    public function addExtra($extra, $type = 'js'){
        $this->addNode(new cdn\CDNNode($extra), $type);
    }

    /**
     * Método que adiciona um Nodo CDN direto a lista de dependencias.
     *
     * @param cdn\CDNNode $node
     * @param string $type
     * @return void
     */
    public function addNode(cdn\CDNNode $node, $type = 'js'){
        if($type == 'js'){
            $this->js[] = $node;
        }else{
            $this->css[] = $node;
        }
    }

    public function add($lib)
    {
        if ($this->isAdd($lib)) {
            return;
            #TODO verificar o quanto prejudica a performance e se é necessário logar iiso
        }
        $this->libVerify[strtolower($lib)] = 1;
        $cdnFind = 0;
        if (isset($this->json['js'][$lib])) {
            $this->js[] = $this->getCDN($lib);
            $cdnFind = 1;
        }
        if (isset($this->json['css'][$lib])) {
            $this->css[] = $this->getCDN($lib, 'css');
            $cdnFind = 1;
        }
        return $cdnFind;
    }

    public function isAdd($lib)
    {
        if (isset($this->libVerify[strtolower($lib)])) {
            return true;
        }
    }

    private function defineCaminho()
    {
        return CORE . 'view/cdn/cdn.json';
    }

    /**
     *
     * @param string $libName
     * @return string URI CDN de uma biblioteca
     */
    private function getCDN($libName, $type = 'js')
    {
        if (!$this->json) {
            $this->build();
        }
        if (DEBUG){
            if( isset($this->json[$type][$libName]['debug'])) {
                return $this->cdnDebug($libName, $type);
            }else if(isset($this->json[$type][$libName]['alternative'])){
                return $this->getOfflineScript($this->json[$type][$libName]);
            }
        }
        if (isset($this->json[$type][$libName]) && !$this->offline) {
            return new cdn\CDNNode($this->json[$type][$libName]);
        } else {
            return new cdn\CDNNode();
        }
    }
    
    /**
     * Retorna o endereço da Lib gerenciada pelo Yarn.
     *
     * @param mixed $lib
     * @return cdn\CDNNode
     */
    private function getOfflineScript($lib){
        return new cdn\CDNNode( '/vendor/' . $lib['alternative']);
    }

    private function cdnDebug($libName, $type = 'js')
    {
        $debug = $type == 'js' ? '/debug' : '/';
        $path = '/'. $type . $debug . '/' . $libName . '/' . $libName . '.' . $type;
        
        if ($this->view) {
            $path = $this->view->resolveAssetPath($path);
        }
        
        return new cdn\CDNNode($path);
    }
    
  
}
