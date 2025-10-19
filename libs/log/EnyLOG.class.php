<?php

namespace core\libs\log;

use Psr\Log\AbstractLogger;

/**
 * Summary of EnyLOG
 * 
 * 
 */
class EnyLOG extends AbstractLogger
{

    private $file;
    private $fileError;

    public function __construct()
    {
        $date = date('Y-m-d');
        $this->file = ROOT . '../z_data/logs/ENY_LOG_' . $date . '.log';
        $this->fileError = ROOT . '../z_data/logs/ENY_ERROR_LOG_' . $date . '.log';

    }

    public function log($level, $message, array $context = []): void
    {
        $this->escreveNoArquivo($message, $level, $this->file);
    }

    public function error($message, array $context = [])
    {
        $this->escreveNoArquivo($message . ']#[Detalhes]' . $this->getDetalhes(), \Psr\Log\LogLevel::ERROR, $this->fileError);
    }

    public function put($log, $file)
    {
        $this->escreveNoArquivo($log, 1, $file);
    }

    public function getUsuario()
    {
        $id = \core\libs\login\Login::idUsuario();
        if ($id == -1) {
            return 'NO_LOGGED_USER';
        }
        return 'USER_ID:' . $id;
    }

    private function getDetalhes()
    {
        //remove user do log
        $session = $_SESSION;
        unset($session['user']);
        $dados = [
            'backtrace' => json_encode(debug_backtrace()),
            'POST' => json_encode($_POST),
            'SESSION' => json_encode($session),
            'userAgent' => $_SERVER['HTTP_USER_AGENT']??'CURL',
            'url' => $_SERVER['REQUEST_URI']??'\0/',
        ];
        return json_encode($dados);
    }

    private function escreveNoArquivo($message, $level, $arquivo)
    {
        // data atual
        $date = date('Y-m-d H:i:s');

        // formata a mensagem do log
        // 1o: data atual
        // 2o: nível da mensagem (INFO, WARNING ou ERROR)
        // 4o: usuário
        // 3o: a mensagem propriamente dita
        // 5o: uma quebra de linha
        $message = preg_replace( "/\r|\n/", "", $message);
        $msg = sprintf("[%s]#[%s]#[%s]#[MESSAGE: %s]%s", $date, $level, $this->getUsuario(), $message, PHP_EOL);

        // escreve o log no arquivo
        // é necessário usar FILE_APPEND para que a mensagem seja escrita no final do arquivo, preservando o conteúdo antigo do arquivo
        file_put_contents($arquivo, $msg, FILE_APPEND);
    }

}
