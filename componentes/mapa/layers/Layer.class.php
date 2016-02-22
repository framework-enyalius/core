<?php

namespace core\components\mapa\layers;

/**
 * Description of Layer
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package 
 */
abstract class Layer
{

    protected static $i = 0;
    protected $label;

    /**
     * Método que retorna o valor da variável label
     *
     * @return String - Valor da variável label
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * Método que seta o valor da variável label
     *
     * @param String $label - Valor da variável label
     */
    public function setLabel($label)
    {
        $label = trim($label);
        $this->label = $label;
        return true;
    }

}
