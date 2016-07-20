<?php

namespace core\libs\login;

/**
 * Classe que extende o Login padrão do Enyalius para poder trabalhar com ActiveDirectory ou LDAP
 * 
 * @author  Marcio Bigolin <marcio.bigolinn@gmail.com>
 */
class LDAP extends Login {

    private $server = null;
    private $ldapConection = null;
    private $prefixo = 'CAMPUSCANOAS\\';

    /**
     * Método que retorna o valor da variável server
     *
     * @return String - Valor da variável server
     */
    public function getServer() {
        return $this->server;
    }

    /**
     * Método que seta o valor da variável server
     *
     * @param String $server - Valor da variável server
     */
    public function setServer($server) {
        $server = trim($server);
        $this->server = $server;
        return true;
    }
    
    /**
     * ESSE MÉTODO pode gera problemas de segurança
     * 
     * TODO fazer testes do impacto.
     * 
     * @param String $login
     * @param String $senha
     */
    public function fakeLogin($login, $senha){
    	if(!DEBUG){
    		throw new \ProgramacaoException('Você não pode executar o método FakeLogin em ambiente de produção');
    	}
    	$this->geraObjSessao($login, $senha);        
    }

    public function verificaLoginSenha($login, $senha) {

        if ($this->realizaConexao($login, $senha)) {
            $this->geraObjSessao($login, $senha);
        } else {
            unset($_SESSION['user']);
        }
    }

    private function realizaConexao($usuario, $senha) {
        if (!$this->server) {
            throw new \ProgramacaoException('Você deve setar o servidor de LDAP');
        }
        if (empty($usuario) || empty($senha)) {
            throw new \ErrorException('Usuario e senha inválidos');
        }
        $ldapserver = $this->server;
        $ldapuser = $this->prefixo . $usuario;
        $ldappass = $senha;
        $this->ldapConection = ldap_connect($ldapserver);
        if ($this->ldapConection) {
            echo ldap_bind($this->ldapConection, $ldapuser, $ldappass);
            if (!ldap_bind($this->ldapConection, $ldapuser, $ldappass)) {
                throw new \ErrorException('Usuario e senha inválidos');
            }
            echo 'conectou';
            return true;
        }
        throw new \DomainException('Não foi possível conectar');
    }

    public function recuperaDados($username) {
        if ($this->ldapConection) {
            $ou_dn = "DC=canoas,DC=ifrs,DC=edu,DC=br";
            $filter = "(&(objectCategory=user)(sAMAccountName=$username))";
            $search = ldap_search($this->ldapConection, $ou_dn, $filter);
            $info = ldap_get_entries($this->ldapConection, $search);
            return $info[0];
        } else {
            $this->ldapConection = ldap_connect($this->server);
        }
    }

    public function verificaLogado() {
        if (array_key_exists('user', $_SESSION)) {
            #FIXME Gerar isso de forma segura
            return true;
        } else {
            return false;
        }
    }

    public function __destruct() {
        if ($this->ldapConection) {
            ldap_set_option($this->ldapConection, LDAP_OPT_REFERRALS, 0);
        }
    }

}
