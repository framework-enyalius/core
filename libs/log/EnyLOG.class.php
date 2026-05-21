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
    private $frontEndErrors = [];

    //Dados de sessão que não devem ser salvos nos arquivos de Log
    private $blackList = ['CacheUtil', 'user', 'GEMINI_API_KEY', 'API_KEY'];



    public function __construct()
    {
        $date = date('Y-m-d');
        $this->file = ROOT . '../z_data/logs/ENY_LOG_' . $date . '.log';
        $this->fileError = ROOT . '../z_data/logs/ENY_ERROR_LOG_' . $date . '.log';
    }



    public function getFrontEndErrors()
    {
        return $this->frontEndErrors;
    }

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $this->escreveNoArquivo($message, $level, $this->file);
    }

    public function error(string|\Stringable $message, array $context = []): void
    {
        $this->frontEndErrors[] = $message;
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
        //remove dados sensiveis ou desnecessarios do log
        $session = isset($_SESSION) ? $_SESSION : [];
        $sessionStr = '';
        if (count($session)) {
            // Se houver sessão, fazemos um dump em arquivo e salvamos o MD5 no log
            $sessionStr = json_encode($session);
            if (!empty($session)) {
                $md5 = md5($sessionStr);
                $sessionDir = ROOT . '../z_data/logs/sessions/';
                if (!is_dir($sessionDir)) {
                    @mkdir($sessionDir, 0777, true);
                }
                $sessionFile = $sessionDir . 'SESS_' . $md5 . '.json';
                if (!file_exists($sessionFile)) {
                    @file_put_contents($sessionFile, $sessionStr);
                }
                $sessionStr = "SESS_DUMP:" . $md5;
            }

            foreach ($this->blackList as $key) {
                unset($session[$key]);
            }
            $sessionStrTmp = json_encode($session);
            if (strlen($sessionStrTmp) > 500) {
                $sessionStrTmp = json_encode(array_keys($session)) . " [Sessão muito grande]";
            }
            $sessionStr = "['MD5_SESSION_DUMP'] = $md5; DUMP => $sessionStrTmp";
        }



        $dados = [
            'backtrace' => json_encode(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10)),
            'POST' => json_encode($_POST),
            'SESSION' => $sessionStr,
            'userAgent' => $_SERVER['HTTP_USER_AGENT'] ?? 'CLI/Worker',
            'url' => $_SERVER['REQUEST_URI'] ?? 'CLI',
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
        // Normalize non-string inputs (arrays/objects) to JSON so we don't lose structure
        if (is_array($message) || is_object($message)) {
            $message = json_encode($message, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            // Force to string to avoid warnings
            $message = (string) $message;
        }

        // Remove any kind of newline/line-separator characters so logs remain single-line.
        // This covers CR/LF, vertical tab, form feed and Unicode line separators U+2028/U+2029.
        $message = preg_replace('/\r\n|\r|\n|\x0B|\f|\x{2028}|\x{2029}/u', ' ', $message);

        // Collapse multiple whitespace characters into single space and trim edges
        $message = preg_replace('/[\s\t]+/u', ' ', $message);
        $message = trim($message);
        $msg = sprintf("[%s]#[%s]#[%s]#[MESSAGE: %s]%s", $date, $level, $this->getUsuario(), $message, PHP_EOL);

        // escreve o log no arquivo
        // é necessário usar FILE_APPEND para que a mensagem seja escrita no final do arquivo, preservando o conteúdo antigo do arquivo
        file_put_contents($arquivo, $msg, FILE_APPEND);
    }

}
