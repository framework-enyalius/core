<?php

/**
 * Description of MenuItem
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package 
 */
class MenuItem
{
    private $label;
    private $caminho;
    private $tipo = 'html';
    private $funcao;
    
    
    public function getLabel()
    {
        return $this->label;
    }

    public function getCaminho()
    {
        return $this->caminho;
    }

    public function setLabel($label)
    {
        $this->label = $label;
        return $this;
    }

    public function setCaminho($caminho)
    {
        $this->caminho = $caminho;
        return $this;
    }


    
}
