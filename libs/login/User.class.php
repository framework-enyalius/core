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
    private $id;
    private $user;
    private $pass;
    private $access = 1000;
    
    public function __construct($login)
    {
        $this->login = $login;
    }
    
    public function getId()
    {
        return $this->id;
    }

    public function getUser()
    {
        return $this->user;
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

    public function setUser($user)
    {
        $this->user = $user;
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
