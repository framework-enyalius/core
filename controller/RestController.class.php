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
     * @return void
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
        $this->response($response, $code);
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
        if ($this->metodoRequisicao() == 'GET' && is_numeric($this->method)) {
            return $this->_load($this->method);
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
        return JSON::decode(file_get_contents('php://input'), true);
    }

    /**
     * Ponto de entrada principal para o controlador.
     * 
     * Despacha a requisição para o manipulador de método apropriado com base no verbo HTTP.
     */
    public function index()
    {
        if ($this->metodoRequisicao() == 'GET') {
            $this->_get();
        } elseif ($this->metodoRequisicao() == 'POST') {
            $this->_post();
        } elseif ($this->metodoRequisicao() == 'PUT') {
            $this->_put();
        } elseif ($this->metodoRequisicao() == 'DELETE') {
            $this->_delete();
        }
        dd('cai aqui');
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
     * @return void
     */
    protected function _put()
    {
        $this->response('Método não permitido', 400);
    }

    /**
     * Manipulador para requisições DELETE.
     * Deve ser sobrescrito pelas subclasses.
     * 
     * @return void
     */
    protected function _delete()
    {
        JSON::decode(file_get_contents('php://input'), true);
    }

    /**
     * Recupera o método de consulta HTTP (verbo).
     * 
     * @return string O método da requisição (ex: 'GET', 'POST').
     */
    private function metodoRequisicao()
    {
        return $_SERVER['REQUEST_METHOD'];
    }
}