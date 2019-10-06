<?php

/**
 * Description of AbstractController
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package core.controller 
 */
abstract class AbstractController {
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
    public function redirect($url){
        if(!empty($url)){
            header('Location: '. $url);
        }
    }    
    
    /**
     * Captura todos os argumentos extras passados para o método via URL
     * 
     * @param int $pos posição do argumento extra começa com 0
     * @param CONST $filter Filtro de Sanitize que pode ser utilizado por padrão Trata uma string
     * @return string
     */
    protected function getArg($pos, $tipo = FILTER_SANITIZE_STRING){
        if(isset($GLOBALS['ARGS'][$pos])){
            return filter_var($GLOBALS['ARGS'][$pos], $tipo);
        }
        return '';
    }

    /**
     * Recebe um array e trata os dados o método é recursivo caso receba um 
     * array.
     * 
     * @param Array $array
     * @return Array
     */
    public function trataArrayDados($array) {
        foreach ($array as $key => $value) {
            if (is_array($value)){ 
                $array[$key] = $this->trataArrayDados($value);                
            }else if (is_int($value)){ 
                $array[$key] = filter_var($value, FILTER_SANITIZE_NUMBER_INT); 
            } else if (is_float($value)){ 
                $array[$key] = filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION);
            } else if (is_string($value)){ 
                $array[$key] = filter_var($value, FILTER_SANITIZE_STRING);                 
            } else {
                $array[$key] = filter_var($value, FILTER_DEFAULT); continue;
            }
        }        
        return $array;
    }
    
    /**
     * Garante o retorno de um Int.
     * 
     * @param misc $value
     * @return int
     */
    protected function trataInt($value){
        return filter_var($value, FILTER_SANITIZE_NUMBER_INT); 
    }
    
    /**
     * Trata o campo para não aceitar uma string maliciosa.
     * 
     * @param type $value
     * @return type
     */
    protected function trataString($value){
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
    protected function trataPost($indice, $filter = FILTER_SANITIZE_STRING){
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
    protected function trataGet($indice, $filter = FILTER_SANITIZE_STRING){
        return filter_input(INPUT_GET, $indice, $filter);
    }

    /**
     * 
     * @param String $message
     */    
    protected function error400($message){
        $this->view->setRenderizado(); 
        http_response_code(400);
        echo $message;
        exit();
    }

    public function __destruct() {
        if(isset($this->view) && !$this->view->isRender()){
            $this->view->render();
        }
    }
}
