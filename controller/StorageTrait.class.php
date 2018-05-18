<?php

namespace core\controller;

/**
 *  Trait que implementa a funcionalidade de adicionar/gerenciar informações na
 *  sessão de forma transparente ao usuário
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @author Larissa Rosa
 */
trait StorageTrait{
    
    /**
     * Adiciona um dado na sessão 
     * 
     * @param String $key
     * @param misc $value
     */
    public function add($key, $value){
        if(is_object($value)){
            $_SESSION['storage'][$key]['object'] = serialize($value);
        }else{
            $_SESSION['storage'][$key] = $value;
        }
    }
    
    public function get($key){
        if(isset($_SESSION['storage'][$key])){
            if(isset($_SESSION['storage'][$key]['object'])){
                return unserialize($_SESSION['storage'][$key]['object']);
            }
            return $_SESSION['storage'][$key];
        }        
        return null;
    }
    
    public function del($key){
        unset($_SESSION['storage'][$key]);
    }
    
}