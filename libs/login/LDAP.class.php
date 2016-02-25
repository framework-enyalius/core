<?php

namespace core\libs\login;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class LDAP extends Login
{

    private $server = null;
    private $ldapConection = null;

    /**
     * Método que retorna o valor da variável server
     *
     * @return String - Valor da variável server
     */
    public function getServer()
    {
        return $this->server;
    }

    /**
     * Método que seta o valor da variável server
     *
     * @param String $server - Valor da variável server
     */
    public function setServer($server)
    {
        $server = trim($server);
        $this->server = $server;
        return true;
    }

    public function verificaLoginSenha($login, $senha)
    {
       
        //if($this->realizaConexao($login, $senha)){
            $_SESSION['id_usuario'] = $this->getIdUsuario($login);
            $_SESSION['senha'] = $this->criptografaSenha($senha);
        //}
    }

    private function getIdUsuario($login)
    {
        $modelo = new \Model();
        foreach ($modelo->queryTable('usuario', 'id_usuario', "usuario = '" . $login . "'") as $val) {
            return $val['id_usuario'];
        }
    }

    private function realizaConexao($usuario, $senha)
    {
        if(!$this->server){
            throw new \ProgramacaoException('Você deve setar o ');
        }
        $ldapserver = $this->server;
        $ldapuser = "CAMPUSCANOAS" . '\\' . $usuario;
        $ldappass = $senha;
        $this->ldapConection = ldap_connect($ldapserver);
        if ($this->ldapConection) {
            $ldapbind = ldap_bind($this->ldapConection, $ldapuser, $ldappass);
            if($ldapbind){
                return true;
            }else{
                throw new \ErrorException('Usuario e senha inválidos');
            }
        } else {
            throw new \DomainException('Não foi possível conectar');
        }
        
        return false;
    }
    
     public function verificaLogado() {
        if ( array_key_exists('id_usuario', $_SESSION) && array_key_exists('senha', $_SESSION)) {            
            #FIXME Gerar isso de forma segura
            return true;
        } else {
            return false;
        }
    }
    
    public function __destruct()
    {
        if($this->ldapConection){
            ldap_set_option($this->ldapConection, LDAP_OPT_REFERRALS, 0);
    }
    }

}
