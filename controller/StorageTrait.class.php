<?php

namespace core\controller;

/**
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @author Larissa Rosa
 */
trait StorageTrait{
    
    public function add($key, $value){
        if(is_object($value)){
            $_SESSION['storage'][$key]['obj'] = serialize($value);
        }if(is_array($value)){
            $_SESSION['storage'][$key]['array'] = $value;
        }else{
            $_SESSION['storage'][$key] = $value;
        }
    }
    
    public function get($key){
        if(isset($_SESSION['storage'][$key])){
            return $_SESSION['storage'][$key];
        }        
        return null;
    }
    
    public function del($key){
        unset($_SESSION['storage']['key']);
    }
    
}