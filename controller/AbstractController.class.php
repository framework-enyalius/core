<?php

/**
 * Description of AbstractController
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package core.controller 
 */
abstract class AbstractController
{

    use \core\controller\StorageTrait;
    use \core\controller\ToolsTrait;

    /**
     *
     * @var AbstractView  
     */
    protected $view;

    /**
     * Método padrão chamado para o controlador caso a ação não seja especificada
     */
    public abstract function index();

    public abstract function paginaNaoEncontrada();

    /**
     * 
     * @param string $url
     */
    public function redirect($url)
    {
        if (!empty($url)) {
            header('Location: ' . $url);
        }
    }

    /**
     * Captura todos os argumentos extras passados para o método via URL
     * 
     * @param int $pos posição do argumento extra começa com 0
     * @param CONST $filter Filtro de Sanitize que pode ser utilizado por padrão Trata uma string
     * @return string
     */
    protected function getArg($pos, $tipo = FILTER_SANITIZE_STRING)
    {
        if (isset($GLOBALS['ARGS'][$pos])) {
            return filter_var($GLOBALS['ARGS'][$pos], $tipo);
        }
        return '';
    }

    /**
     * Método que permite adicionar um argumento para demais métodos. 
     * Útil em redirects
     *
     * @param misc $value
     * @param [int] $pos
     * @return void
     */
    protected function putArg($value, $pos = false){
        if($pos){
            $GLOBALS['ARGS'][$pos] = $value;
        }else{
            $GLOBALS['ARGS'][] = $value;
        }
    }

    /**
     * Método que remove algum arg para passar de um método para outro.
     *
     * @param [type] $pos
     * @return void
     */
    protected function unsetArg($pos){
        unset($GLOBALS['ARGS'][$pos]);
    }

    /**
     * Atalho para facilitar acesso a IDs 
     *
     * @param int $pos
     * @return misc
     */
    protected function getIntArg($pos){
        $val =  $this->getArg($pos, FILTER_SANITIZE_NUMBER_INT);
        if($val === ''){
            return false;
        }
        return $val;
    }

    /**
     * Garante o retorno de um Int.
     * 
     * @param misc $value
     * @return int
     */
    protected function trataInt($value)
    {
        return filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Trata o campo para não aceitar uma string maliciosa.
     * 
     * @param type $value
     * @return type
     */
    protected function trataString($value)
    {
        return filter_var($value, FILTER_SANITIZE_STRING);
    }

    /**
     * Verifica se a váriavel POST existe e a trata de forma adequada para uma string.
     * 
     * Atenção: Caso queira usar valores HTML é necessário mudar a variável opcional FILTER 
     * 
     * @param String $indice
     * @param CONST [$filter] Filtro de Sanitize que pode ser utilizado por padrão Trata uma string
     * @return misc Valor da variavel null no caso de não existir
     */
    protected function trataPost($indice, $filter = FILTER_SANITIZE_STRING)
    {
        return filter_input(INPUT_POST, $indice, $filter);
    }

    /**
     * Verifica se a váriavel GET existe e a trata de forma adequada para uma string.
     * 
     * Atenção: Caso queira usar valores HTML é necessário verificar a variável de outra maneira 
     * 
     * @param String $indice
     * @param CONST [$filter] Filtro de Sanitize que pode ser utilizado por padrão Trata uma string
     * @return misc Valor da variavel null no caso de não existir
     */
    protected function trataGet($indice, $filter = FILTER_SANITIZE_STRING)
    {
        return filter_input(INPUT_GET, $indice, $filter);
    }

    /**
     * Método que retorna 400 
     * 
     * @param String $content
     */
    protected function error400($content)
    {
        $this->response($content, 400);
    }

    /**
     * 
     * @param String $content
     */
    protected function response200($content)
    {
        $this->response($content);
    }

    private function response($content, $code = 200)
    {
        $this->setRenderizado();
        http_response_code($code);
        if(is_array($content) || is_object($content)){
            echo json_encode($content);
        }else{
            echo $content;
        }
        exit();
    }

    protected function setRenderizado()
    {
        if (isset($this->view) && !$this->view->isRender()) {
            $this->view->setRenderizado();
        }
    }

    public function __destruct()
    {
        if (isset($this->view) && !$this->view->isRender()) {
            $this->view->render();
        }
    }

    public function logoEny()
    {
        $this->view->setRenderizado();

        //header('Content-type: image/svg+xml');
        echo file_get_contents(CORE . 'doc/Logotipia/eny.svg');
    }

    public function aboutEny()
    {
        $string = file_get_contents(CORE . 'enyalius');
        $inicio = strpos($string, '# Versão');
        echo 'Versão: ' . substr($string, $inicio + 10, 3);
        echo '<br> Mais informações: <a href="https://gitlab.com/enyalius">https://gitlab.com/enyalius</a>';
        $this->view->setRenderizado();
    }

}
