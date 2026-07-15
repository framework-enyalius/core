<?php

namespace core\libs\login;

/**
 * Classe básica e abstrata de login
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 2.1
 */
abstract class Login
{

    protected $login;
    protected $senha;
    protected $chave;
    protected $nivel;
    protected $redirect = false;

    /**
     *
     * @var User 
     */
    protected $userObject = null;

    /**
     * Construtor que determina qual vai ser a chave criptográfica
     * e qual vai ser a tabela para verificar login e senha
     * 
     * @param string $chave - Chave criptográfica para salgar algoritmo
     */
    public function __construct($chave)
    {
        $this->chave = $chave;
        $this->nivel = 0;
        if (isset($_SESSION['LOGIN_REDIRECTION'])) {
            $this->redirect = $_SESSION['LOGIN_REDIRECTION'];
        }
        
        if(isset($_SESSION['user'])){
            $this->userObject = unserialize($_SESSION['user']);
        }
    }

    /**
     * Método que verifica o Login e Senha 
     * 
     * @return bool 
     */
    public abstract function verificaLoginSenha($login, $senha);

    public function getNivelUsuario()
    {
        return $this->nivel;
    }

    //TODO Isso não devi estar aqui ta 
    public function addValue($key, $value)
    {
        $this->userObject->addExtra($key, $value);
    }

    public function getValue($key)
    {
        return $this->userObject->getExtra($key);
    }

    public static function idUsuario()
    {
        if (isset($_SESSION['user'])) {
            $usuario = unserialize($_SESSION['user']);
            return $usuario->getId();
        }
        return -1;
    }

    /**
     * Verifica se existe um usuário logado.
     * 
     * 
     * @return boolean
     */
    public function verificaLogado()
    {
        $this->userObject = User::unserialize();
        if ($this->userObject != null) {
            return $this->verificaLoginSenha($this->userObject->getLogin(), $this->userObject->getPass());
        } else {
            return false;
        }
    }

    /**
     * 
     * @return int id do usuário no sistema
     */
    public function getIdUsuario()
    {
        return $this->userObject->getId();
    }

    /**
     * 
     * @param string $senhaUsuario
     * @param string $senhaBanco
     * @return boolean
     */
    protected function verificaSenha($senhaUsuario, $senhaBanco)
    {
        $senhaCriptografada = (string)$this->criptografaSenha($senhaUsuario);
        $senhaBanco = (string)$senhaBanco;
        if (strcmp($senhaCriptografada, $senhaBanco) === 0) {
            return true;
        } else {
            return false;
        }
    }

    protected function geraObjSessao($login, $senha)
    {
        $this->userObject = new User($login);
        $this->userObject->setPass($senha);
        $this->userObject->serialize();
        return $this->userObject;
    }

    /**
     * Metodo que será chamado na serialização do objeto
     * Este metodo retorna um array com os nomes dos campos que
     * serão guardados
     *
     * @return array
     */
    public function __sleep()
    {
        return array('idLogin', 'senha');
    }

    public function logout()
    {
        unset($_SESSION['user']);
        $this->userObject = null;
    }

    /**
     * 
     * @param string $senha
     * @return string
     * @deprecated since version 1.2
     */
    public function criptografaSenha($senha)
    {
        //@deprecated
        return User::geraHashSenha($senha);
    }

    /**
     * Função que salva um redirect 
     * 
     * Usar a versão estática para não precisar ficar criando objeto para essa funcionalidade
     *
     * @deprecated 2.1 
     * @return void
     */
    public function saveRedirect()
    {
        $_SESSION['LOGIN_REDIRECTION'] = filter_var($_SERVER['REQUEST_URI']);
    }

    /**
     * Método que permite salvar um redirect em caso de login
     * 
     * Quando uma página que necessita de login for acessada,
     * o sistema irá redirecionar para a página de login,
     * após o login, o sistema irá redirecionar para a página
     *
     * @return void
     */
    public static function registerRedirect()
    {
        if (self::podeRegistrarRedirecionamento()) {
            $_SESSION['LOGIN_REDIRECTION'] = filter_var($_SERVER['REQUEST_URI']);
            $_SESSION['LOGIN_REDIRECTION_TIME'] = time();
        }
    }

    /**
     * Valida se a requisição atual é elegível para ser um destino de redirecionamento pós-login.
     * Evita salvar requisições AJAX, requisições de API (JSON) ou arquivos estáticos.
     * 
     * @return bool
     */
    private static function podeRegistrarRedirecionamento()
    {
        // 1. Deve ser obrigatoriamente uma requisição GET
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            return false;
        }

        // 2. Não deve ser requisição AJAX tradicional (XMLHttpRequest)
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            return false;
        }

        // 3. Não deve esperar resposta em JSON (comum em chamadas Fetch de SPAs como React)
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos(strtolower($_SERVER['HTTP_ACCEPT']), 'application/json') !== false) {
            return false;
        }

        // 4. Não deve ser uma rota que explicitamente contenha "ajax" ou "api" no caminho
        $uri = strtolower($_SERVER['REQUEST_URI'] ?? '');
        if (strpos($uri, '/api/') !== false || strpos($uri, 'ajax') !== false) {
            return false;
        }

        // 5. Evita salvar se for requisição de arquivo/asset estático (ex: 404 de imagem ou mapa)
        $extension = pathinfo(parse_url($uri, PHP_URL_PATH), PATHINFO_EXTENSION);
        if ($extension && in_array($extension, ['json', 'xml', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'css', 'js', 'ico', 'map', 'woff', 'woff2', 'ttf'])) {
            return false;
        }

        return true;
    }

    /**
     * Verifica se foi enviado um link anteriormente para fazer o 
     * redirect automatico
     * 
     * @param \AbstractController $c
     * @param string $redirect
     */
    public function redirect(\AbstractController $c, $redirect)
    {

        if (isset($_SESSION['LOGIN_REDIRECTION'])) {
            $r = $_SESSION['LOGIN_REDIRECTION'];
            $time = $_SESSION['LOGIN_REDIRECTION_TIME'] ?? 0;
            unset($_SESSION['LOGIN_REDIRECTION']);//Consome o redirect
            unset($_SESSION['LOGIN_REDIRECTION_TIME']);
            
            // Só redireciona se foi registrado nos últimos 10 minutos (600s)
            if (time() - $time < 600) {
                $redirect = $r;
            }
        }
        session_write_close();        
        $c->redirect($redirect);
    }

    /**
     * Método destrutor se o objeto de usuario não estiver vazio salva as alterações.
     */
    public function __destruct()
    {
        if ($this->userObject !== null) {
            $_SESSION['user'] = serialize($this->userObject);
        }
    }

}
