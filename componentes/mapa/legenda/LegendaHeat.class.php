<?php

/*
 * Copyright .
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *      http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

/**
 * Description of LegendaHeat
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package 
 */
class LegendaHeat extends Legenda
{
    private $id;
    private $itens;
    private $gid;
    private $vetorDados;
    
    public function __construct($vetorDados, $gid = 'codGeo')
    {
        $this->vetorDados = $vetorDados;
        $this->id = self::$i++;
        $this->gid = $gid;
    }
    
    public function addItem(ItemLegendaHeat $item){
        $this->itens[] = $item;
    }
   
        public function getVariavel(){
        return 'legenda'.$this->id ;
    }
    public function getFormatter()
    {
        return 'function(feature, resolution){' .PHP_EOL
        . '  var data = feature.getProperties();
             var valor = ' . $this->vetorDados . '[data.' . $this->gid. '];
            var cor = getCor(valor, legenda'.$this->id.');

    return [new ol.style.Style({
            fill: new ol.style.Fill({
                color: cor
            })
        })];'
        
        . '}' .PHP_EOL;
    }
    
    public function __toString()
    {
        return 'var legenda'.$this->id . ' = ' . json_encode($this->itens)
                . ';' . PHP_EOL;
    }

}
