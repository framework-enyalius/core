<?php


abstract class RestController extends AbstractController{
    
    use LoginTrait;

    /** @var Usuario   */
    protected $user;

    

    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8'); #precisa repassar varias funções no revisão para evitar erro no cliente
        if(!$this->verificaLogado()){
            $this->response('Não autorizado', 401);
        }
    }

    public function paginaNaoEncontrada()
    {
        if($this->metodoRequisicao() == 'GET' && is_numeric($this->method)){
            return $this->_load($this->method);
        }
        $this->response('Página não encontrada', 404);
    }

    protected function dadosEntrada()
    {
        return JSON::decode(file_get_contents('php://input'), true);
    }
    
    public function index()
    {
        if($this->metodoRequisicao() == 'GET'){
            $this->_get();
        }elseif($this->metodoRequisicao() == 'POST'){
            $this->_post();
        }elseif($this->metodoRequisicao() == 'PUT'){
            $this->_put();
        }elseif($this->metodoRequisicao() == 'DELETE'){
            $this->_delete();
        }
        dd('cai aqui');
    }
    
    #@GET
    protected function _get(){
        $this->response('Método não permitido', 400);
    }
    
    #@GET
    protected function _load(int $id){
        $this->response('Método não permitido', 400);
    }
    
    #@POST
    protected function _post(){
        $this->response('Método não permitido', 400);
    }
    
    #@PUT
    protected function _put(){
        $this->response('Método não permitido', 400);
    }
    
    #@DELETE
    protected function _delete(){
        JSON::decode(file_get_contents('php://input'), true);
    }
    

    private function metodoRequisicao()
    {
        return $_SERVER['REQUEST_METHOD'];
    }
}