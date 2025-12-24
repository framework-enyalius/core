<?php

/**
 * Classe que implementa os métodos e configurações necessárias para o sistema de erro
 * dos sistemas.
 * 
 * 1.2.0 - 2014-12-15 - Printando back trace
 * 2.0 - Se já tiver um cabeçalho JSON envia o erro em formato JSON
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 2.0 - 2014-12-15
 */
class ErrorHandler {

    private static $logarBanco = true;
    private static $enviarEmail = true;
    private static $salvarArquivo = true;
    private static $enderecoArquivoLog = true;
   
    private $errorLog;
    private $errosSistema = '';    
    private $ocultarNotices = false;

    public static $exit = false;
    public static $modoHTML = true;//Rever onde está sendo usado isso

    private $modo = 'ssr'; //Se é o servidor ou cliente que renderiza o erro em modo Debug
    

    /**
     * 
     * @param Exception $e
     */
    public function logarExcecao($e) {
        list($severidade, $sair) = ErrorHandler::nivelErro($e);
        $this->errorLog = $this->geraString($e, $severidade);
        
        _LOG::error($this->errorLog);
        //Modo de desenvolvimento
        if (DEBUG == true) {
            $this->errosSistema = $this->geraResposta($e, $severidade);
        } else {
            $this->mandarEmail($e, $severidade);
        }
        if($sair && DEBUG){                     
            exit();
        }else if($sair){
            header('Location: '. ERROR_PAGE);
        }     
        throw $e;
    }

    /**
    * Envia um email para os programadores do sistema e caso a variável 
    * esteja indefinida não envia e-mail. 
    */
    public static function mandarEmail($e, $severidade) {
        $hand = new ErrorHandler();
        if (isset($GLOBALS['EMAILS_PROGRAMADORES'])) {
            $emails = $GLOBALS['EMAILS_PROGRAMADORES'];
            MailUtil::sendMail($GLOBALS['MAIL_CONFIG']['FROM'], $emails, '[SYSTEM] - ' . $e->getMessage(), $hand->geraHtml($e, $severidade));            
        }
    }  
    
    public function getOcultarNotices() 
    {
        return $this->ocultarNotices;
    }

    public  function setOcultarNotices($ocultarNotices) 
    {
        $this->ocultarNotices = $ocultarNotices;
    }
    
    private function geraString($e, $severidade)
    {
        $string  =  '>ENY[' . $severidade. ']' . PHP_EOL;
        $string .=  '    [MENSAGEM] = ' . $e->getMessage() . PHP_EOL;
        $string .=  '    [ONDE]     = ' .$e->getFile() .  PHP_EOL;
        $string .=  '    [LINHA]    = ' . $e->getLine();
        return $string;
    }
    
    private function geraHtml($e, $severidade) {
        $html = '<div style="text-align: center;">';
        $html .= '  <h2 style="color: rgb(190, 50, 50);">Erro não tratado:</h2>';
        $html .= '  <table style="width: 800px; display: inline-block; border: 2px solid black;">';
        $html .= '<tr style="background-color:rgb(230,230,230); color: black !important;"><th style="width: 80px;">Capturado por</th><td>' . get_class($e) . "</td></tr>";
        $html .= "<tr style='background-color:rgb(230,230,230); color: black !important;'><th style='width: 80px;'>Tipo </th><td>" . $severidade . "</td></tr>";
        $html .= "<tr style='background-color:rgb(240,240,240); color: black !important;'><th>Mensagem</th><td>{$e->getMessage()}</td></tr>";
        $html .= "<tr style='background-color:rgb(230,230,230); color: black !important;'><th>Arquivo</th><td>{$e->getFile()}</td></tr>";
        $html .= "<tr style='background-color:rgb(240,240,240); color: black !important;'><th>Linha</th><td>{$e->getLine()}</td></tr>";
        $html .= '<tr style="background-color:rgb(240,240,240); color: black !important;"><th>Pilha</th><td><pre style="text-align: left;">' . $e->getTraceAsString() . '</pre></td></tr>';
        if (get_class($e) == 'SQLException') {
            $html .= '<tr style="background-color:rgb(240,240,240); color: black !important;"><th>SQL</th><td><pre style="text-align: left;">' . $e->getQuery() . '</pre></td></tr>';
        }
        $html .= '</table></div>' . PHP_EOL;
        return $html;
    }

    private function geraResposta($e, $severidade) {
        // 1. Verifica se o cabeçalho JSON já foi definido na lista de headers
        $isJson = false;
        foreach (headers_list() as $header) {
            if (stripos($header, 'Content-Type: application/json') !== false) {
                $isJson = true;
                break;
            }
        }
        // 2. Se for JSON, monta o array e retorna o json_encode
        if ($isJson) {
            $this->modo =  'csr';
            $dados = [
                'erro'          => true,
                'capturado_por' => get_class($e),
                'tipo'          => $severidade,
                'mensagem'      => $e->getMessage(),
                'arquivo'       => $e->getFile(),
                'linha'         => $e->getLine(),
                'pilha'         => explode(PHP_EOL, $e->getTraceAsString()), // explode para ficar legível no JSON
            ];
            // Adiciona o SQL se for uma SQLException
            if (method_exists($e, 'getQuery')) {
                $dados['sql'] = $e->getQuery();
            }
            return JSON::encode($dados);
        }
        // 3. Se não for JSON, retorna o seu HTML original
        return $this->geraHtml($e, $severidade);
    }

    private static function logarEmArquivo()
    {
        
    }

    private static function nivelErro($e) 
    {
        $severidade = method_exists($e, 'getSeverity') ? $e->getSeverity() : -1;
        // Para saber mais sobre os tipos de erros que o PHP gera ver
        // http://php.net/manual/pt_BR/errorfunc.constants.php
        $exit = false;
        switch ($severidade) {
            case -1: //Exceção simples
                $type = 'Exception';
                break;
            case E_USER_ERROR:
                $type = 'Fatal Error';
                $exit = true;
                break;
            case E_USER_WARNING:
            case E_WARNING:
                $type = 'Warning';
                break;
            case E_USER_NOTICE:
            case E_NOTICE:
            case E_STRICT:
                $type = 'Notice';
                break;
            case E_RECOVERABLE_ERROR:
                $type = 'Catchable';
                break;
            case E_PARSE:
            case E_USER_DEPRECATED:
            case E_COMPILE_WARNING: 
                $type = 'Sintax Error';
                $exit = true;
                break;
            default:
                $type = 'Unknown Error';
                $exit = true;
                break;
        }

        return array($type, $exit);
    }
    
    public function __destruct() {
        if(DEBUG){
            if( $this->modo == 'ssr'){
                $msgsErro  = '<div  class="errosDEBUG" style="background-color:white; ">' . $this->errosSistema . '</div>';
                $msgsErro .= '<script>console.log('. json_encode($this->errorLog) . ');</script>';
                if(self::$modoHTML){
                    echo $msgsErro;
                }else{
                    echo $this->errorLog . PHP_EOL . PHP_EOL;
                    exit;
                }           
            }else{
                // 1. Limpa qualquer erro ou texto que tenha sido impresso antes
                if (ob_get_length()) {
                    ob_clean();
                }
                http_response_code(500);
                echo $this->errosSistema;
                exit;
            }
        } 
        if(ErrorHandler::$exit){
            exit();
        }
    }

}
