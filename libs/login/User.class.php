<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace core\libs\login;

/**
 * Description of User
 *
 * @author marcio
 */
class User
{
    private $id = null;
    private $login = null;
    private $pass = null;
    private $access = 1000;
    private $extras = array();
    
    public function __construct($login)
    {
        $this->login = $login;
    }
    
    public function addExtra($key, $value){
        $this->extras[$key] = $value;
    }
    
    public function getExtra($key){
        if(!isset($this->extras[$key])){
            return '';
        }
        return $this->extras[$key];
    }
    
    public function getId()
    {
        return $this->id;
    }

    public function getLogin()
    {
        return $this->login;
    }

    public function getPass()
    {
        return $this->pass;
    }

    public function getAccess()
    {
        return $this->access;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function setLogin($login)
    {
        $this->login = $login;
        return $this;
    }

    public function setPass($pass)
    {
        $this->pass = $pass;
        return $this;
    }

    public function setAccess($access)
    {
        $this->access = $access;
        return $this;
    }


}
