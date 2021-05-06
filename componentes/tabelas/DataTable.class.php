<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of DataTable
 *
 * @author marci
 */
class DataTable extends Componente
{
    protected static $adicionado = false;
    private static $cont = 0;
   
    
    public function __construct($id)
    {
        $this->id = $id;
    }
    
    public function add()
    {
        if (!self::$adicionado) {
            $this->view->addLibJS('jquery.dataTables.min', '/vendor/datatables.net/js/');
            $this->view->addAbsoluteCSS('/vendor/datatables.net-dt/css/jquery.dataTables.min.css');

            self::$adicionado = true;
            $this->view->addSelfScript('var dataTables = new Array();', true);
        }
        $this->view->addSelfScript('dataTables[' . self::$cont . '] =   $("' . $this->id . '").DataTable({
            "language": {
                url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Portuguese-Brasil.json"
            }
        } );
        $("' . $this->id . '").addClass("table-bordered");
        ', true);
        self::$cont++;
    }

}
