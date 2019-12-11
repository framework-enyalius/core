<?php

namespace core\components;

/**
 * A classe HTMLEditor permite que seja adicionado o componente Froala em textAreas
 * tornando em um poderoso editor WYSIWYG HTML
 * 
 * Mais informações em https://www.froala.com/wysiwyg-editor
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @package core.componentes
 * @version 1.0.0 10/12/2019
 */
class HTMLEditor implements Componente{
    private static $adicionado = false;
    private static $cont = 0;
    private $id;

    public function __construct($id){
        $this->id = $id;
    }
    
    public function adicionaComponente(Visualizador $visualizador) {
        if(!self::$adicionado){
            $visualizador->addJquery();
            $visualizador->addLibJavaScript('componentes/autoComplete/typeahead');
            $visualizador->addLibJavaScript('componentes/autoComplete/autocomplete');
            $visualizador->addLibCss('componentes/autoComplete/typeahead');
            self::$adicionado = true;
            $visualizador->addScriptInterno('var autoComplete = new Array();');
        }
        
        $visualizador->addScriptInterno('autoComplete['.self::$cont.'] = new Object();');
        $visualizador->addScriptInterno('autoComplete['.self::$cont.'].idCampo = "'.$this->id.'";');
        self::$cont++;
    }
}
