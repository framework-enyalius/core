<?php

/**
 * Geração de um menu com base em um JSON. 
 * 
 * O JSON deve conter dois vetores, um para o menu principal e 
 * outro para o menu auxiliar.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package core.view.menu
 */
class MenuMaker
{

    private $menuPrincipal = [];
    private $menuAuxiliar = [];
    private $logo;

    public function readerJson($file)
    {
        $root = json_decode($file);
        if (empty($root)) {
            echo ($file);
            throw new ProgramacaoException("Problema ao fazer parser de JSON verifique o arquivo");
        }
        if (isset($root->menuPrincipal)) {
            $this->menuPrincipal = $root->menuPrincipal;
        }
        if (isset($root->menuAuxiliar)) {
            $this->menuAuxiliar = $root->menuAuxiliar;
        }
    }



    public function setLogo(MenuItem $logo)
    {
        $this->logo = $logo;
    }

    public function getLogo()
    {
        if ($this->logo) {
            return $this->logo;
        } else {
            return new MenuItem('', '');
        }
    }

    public function getMenuPrincipal()
    {
        return $this->menuPrincipal;
    }

    public function getMenuAuxiliar()
    {
        return $this->menuAuxiliar;
    }



}
