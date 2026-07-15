<?php


/**
 * Classe base para controladores RESTful.
 * 
 * Fornece uma estrutura padrão para lidar com métodos HTTP (GET, POST, PUT, DELETE)
 * e gerenciar respostas JSON. Verifica automaticamente a autenticação do usuário.
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0.0
 * @package core.controller
 */
abstract class RestController extends AbstractController
{

    use LoginTrait;

    /** @var Usuario Instância do usuário logado */
    protected $user;

    /** @var array|null Dados injetados para teste unitário */
    protected $testInput = null;

    /** @var int|null Código HTTP de resposta (usado para testes) */
    protected $testResponseCode = null;


    /**
     * Construtor do RestController.
     * 
     * Define o cabeçalho Content-Type como application/json e verifica se o usuário está logado.
     * Caso não esteja logado, retorna uma resposta 401 Unauthorized.
     */
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8'); #precisa repassar varias funções no revisão para evitar erro no cliente
        if (!$this->verificaLogado()) {
            $this->response('Não autorizado', 401);
        }
    }

    /**
     * Resposta de erro padronizada.
     * 
     * Envia uma resposta JSON com status de erro e uma mensagem.
     * Em modo DEBUG, também inclui detalhes técnicos se fornecidos.
     * 
     * @param string $message Mensagem de erro amigável para o usuário.
     * @param int $code Código de status HTTP (padrão 500).
     * @param mixed $technicalDetails Detalhes técnicos opcionais para depuração.
     * @return mixed
     */
    protected function responseError($message, $code = 500, $technicalDetails = null)
    {
        $response = [
            'status' => 'erro',
            'mensagem' => $message
        ];
        if ($technicalDetails && DEBUG) {
            $response['detalhes'] = $technicalDetails;
        }
        return $this->response($response, $code);
    }

    /**
     * Resposta de sucesso (200 OK).
     * 
     * @return mixed
     */
    protected function response200($content)
    {
        return $this->response($content, 200);
    }

    /**
     * Resposta padronizada para API REST.
     * Sobrescreve a versão original para ser testável (não dar exit() em testes).
     * 
     * @param mixed $content Conteúdo da resposta
     * @param int $code Código HTTP
     * @return mixed
     */
    protected function response($content, $code = 200)
    {
        $this->setRenderizado();
        $this->testResponseCode = $code;

        if (!headers_sent()) {
            http_response_code($code);
        }

        $json = (is_array($content) || is_object($content)) ? JSON::encode($content) : $content;

        if ($this->testInput !== null) {
            return $json;
        }

        echo $json;
        exit();
    }

    /**
     * Retorna o código de resposta HTTP gerado em modo de teste.
     * @return int|null
     */
    public function getTestResponseCode()
    {
        return $this->testResponseCode;
    }
    /**
     * Fallback para rotas não encontradas.
     * 
     * Se o nome do método for numérico e a requisição for GET, tenta chamar `_load($id)`.
     * Caso contrário, retorna uma resposta 404 Not Found.
     * 
     * @return mixed
     */
    public function paginaNaoEncontrada()
    {
        // Se o method for numérico, pode ser uma rota REST com ID
        if (is_numeric($this->method)) {
            // Verifica se há args adicionais (ex: /projeto/22/equipe)
            $args = $GLOBALS['ARGS'] ?? [];

            // Se houver args e o primeiro for um nome de método válido
            if (!empty($args) && method_exists($this, $args[0])) {
                $subResource = array_shift($args); // Remove o nome do método dos args
                $id = (int) $this->method;

                // Chama o método de sub-recurso passando o ID
                return $this->{$subResource}($id, ...$args);
            }

            // Caso contrário, tenta carregar o recurso pelo ID
            return $this->index();
        }

        $this->response('Página não encontrada', 404);
    }

    /**
     * Decodifica a entrada JSON do corpo da requisição.
     * 
     * @return array|null Os dados JSON decodificados como um array associativo, ou null em caso de falha.
     */
    protected function dadosEntrada()
    {
        if ($this->testInput !== null) {
            return $this->testInput;
        }
        return JSON::decode(file_get_contents('php://input'), true);
    }

    /**
     * Injeta dados para simular a entrada em testes unitários.
     */
    public function setTestInput(array $dados)
    {
        $this->testInput = $dados;
    }

    /**
     * Retorna o ID do recurso extraído da URL.
     * No framework, este valor é populado em $this->method quando a rota é numérica.
     * 
     * @return int|null
     */
    protected function getId()
    {
        return is_numeric($this->method) ? (int) $this->method : null;
    }

    /**
     * Ponto de entrada principal para o controlador.
     * 
     * Despacha a requisição para o manipulador de método apropriado com base no verbo HTTP.
     */
    public function index()
    {
        $method = $this->metodoRequisicao();
        $id = $this->getId();

        if ($method == 'GET') {
            if ($id !== null) {
                return $this->_load($id);
            }
            return $this->_get();
        } elseif ($method == 'POST') {
            return $this->_post();
        } elseif ($method == 'PUT') {
            return $this->_put($id);
        } elseif ($method == 'DELETE') {
            return $this->_delete($id);
        }
        return $this->response('Método não permitido', 400);
    }

    /**
     * Manipulador para requisições GET para a coleção.
     * Deve ser sobrescrito pelas subclasses.
     * 
     * @return void
     */
    protected function _get()
    {
        $this->response('Método não permitido', 400);
    }

    /**
     * Manipulador para requisições GET para uma entidade específica pelo seu ID.
     * Deve ser sobrescrito pelas subclasses.
     * 
     * @param int $id O ID do recurso a ser carregado.
     * @return void
     */
    protected function _load(int $id)
    {
        $this->response('Método não permitido', 400);
    }

    /**
     * Manipulador para requisições POST.
     * Deve ser sobrescrito pelas subclasses.
     * 
     * @return void
     */
    protected function _post()
    {
        $this->response('Método não permitido', 400);
    }

    /**
     * Manipulador para requisições PUT.
     * Deve ser sobrescrito pelas subclasses.
     * 
     * @param int|null $id
     * @return void
     */
    protected function _put($id = null)
    {
        $this->response('Método não permitido', 400);
    }

    /**
     * Manipulador para requisições DELETE.
     * Deve ser sobrescrito pelas subclasses.
     * 
     * @param int|null $id
     * @return void
     */
    protected function _delete($id = null)
    {
        $this->response('Método não permitido', 400);
    }

    /**
     * Recupera o método de consulta HTTP (verbo).
     * 
     * @return string O método da requisição (ex: 'GET', 'POST').
     */
    protected function metodoRequisicao()
    {
        // Se for um POST, verifica se há uma simulação de outro método (PUT ou DELETE)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_method'])) {
            return strtoupper($_POST['_method']);
        }

        // Caso contrário, retorna o método real da requisição (GET, POST, etc.)
        return $_SERVER['REQUEST_METHOD'];
    }
}