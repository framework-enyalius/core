<?php

namespace core\libs\browser;

use ProgramacaoException;

/**
 * Classe que permite navegar em outros sistemas.
 * 
 * @autor Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0.0
 */
abstract class Browser
{

    /**
     * @var \CurlHandle
     * @access protected
     * @link http://php.net/manual/pt_BR/class.curl.php
     */
    protected $ch;
    protected $options;
    private $requestArgs;
    private $header;
    private $result = null;
    private $body;
    private $cookieFile;
    private $cookies = [];
    protected $url = false;
    private $debug = false;

    /**
     * Construtor da classe que inicializa o cURL e define o arquivo de cookies.
     * 
     * @param string $cookieFile
     * @throws ProgramacaoException
     */
    public function __construct($cookieFile = false)
    {
        $this->cookieFile = $cookieFile ? $cookieFile : $this->geraArquivoCookie();

        $this->ch = curl_init();

        if (FALSE === $this->ch) {
            throw new ProgramacaoException('failed to initialize');
        }
        $this->options();
    }

    /**
     * Realiza a requisição propiamente dita. Caso tenha sido setada 
     * 
     * @param string $url
     * @throws ProgramacaoException
     */
    public function requisita($url = false)
    {
        if (!empty($url)) {
            $this->setUrl($url);
        }
        $this->enviaCookies();
        curl_setopt_array($this->ch, $this->options);
        $result = curl_exec($this->ch);
        if (FALSE === $result) {
            throw new ProgramacaoException(curl_error($this->ch), curl_errno($this->ch));
        }
        $result = mb_convert_encoding($result, 'ISO-8859-1', 'UTF-8');
        $headerSize = curl_getinfo($this->ch, CURLINFO_HEADER_SIZE);
        $this->header = substr($result, 0, $headerSize);
        $this->result = substr($result, $headerSize, strlen($result) - $headerSize);
    }

    public function setReferer($referer)
    {
        curl_setopt($this->ch, CURLOPT_REFERER, $referer);
    }

    public function setOption($OPTION, $value)
    {
        curl_setopt($this->ch, $OPTION, $value);
    }

    /**
     * Array chave valor de variaveis do tipo post.
     * 
     * @param array $array
     */
    public function setRequestArray($array)
    {
        $this->requestArgs = $array;
        #FIXME Ver a questão de array http_build_query
        $this->options[CURLOPT_POSTFIELDS] = $array;
    }

    public function setUrl($url)
    {
        if (!($url == filter_var($url, FILTER_SANITIZE_URL))) {
            throw new ProgramacaoException("URL Inválida $url", 1);
        }
        $this->url = $url;
        $this->options[CURLOPT_URL] = $url;
    }

    public function getBodyCode()
    {
        if (is_null($this->result)) {
            $this->requisita();
        }
        return htmlspecialchars($this->result, ENT_QUOTES | ENT_SUBSTITUTE, 'utf-8');
    }

    public function getHeader()
    {
        if (is_null($this->result)) {
            $this->requisita();
        }
        return $this->header;
    }

    /**
     * Retorna uma string com o resultado do corpo da requisição.
     *  
     * @return string
     */
    public function getResult()
    {
        if (is_null($this->result)) {
            $this->requisita();
        }
        return mb_convert_encoding($this->result, 'UTF-8', mb_list_encodings());
    }

    public function imprimeHeader($fonte = true)
    {
        if (!$this->header) {
            $this->requisita();
        }
        $result = $this->header;
        if ($fonte) {
            echo '<pre>', $result, '</pre>';
            return;
        }
        echo $result;
    }

    public function imprimeBody($fonte = true)
    {
        if (!$this->result) {
            $this->requisita();
        }
        $result = $this->result;
        if ($fonte) {
            $r = htmlspecialchars($result, ENT_QUOTES | ENT_SUBSTITUTE, 'utf-8');
            echo '<pre>', $r, '</pre>';
            return;
        }
        echo $result;
    }

    public function enviaCookies()
    {
        if (count($this->cookies)) {
            curl_setopt($this->ch, CURLOPT_COOKIE, implode('; ', $this->cookies));
        }
    }

    public function getCookieFile()
    {
        return $this->cookieFile;
    }

    public function setCookieFile($cookieFile)
    {
        $this->cookieFile = $cookieFile;
    }

    public function setCookie($chave, $valor)
    {
        $this->cookies[] = $chave . '=' . $valor;
    }

    private function geraArquivoCookie()
    {
        return '/tmp/cookie' . md5(uniqid()) . '.txt';
    }

    protected function options()
    {
        $headers = array("Content-Type:multipart/form-data",
            'Connection: keep-alive'
        ); // cURL headers for file uploading


        $this->options = array(
            CURLOPT_HEADER => true,
            CURLINFO_HEADER_OUT => 1,
            CURLOPT_POST => 1,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_VERBOSE => 1,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIESESSION => 1,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_USERAGENT => $this->getUserAgent(),
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_FOLLOWLOCATION => 1,
            CURLOPT_UNRESTRICTED_AUTH => 1
        );
    }

    protected final function getUserAgent()
    {
        return isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:43.0) Gecko/20100101 Firefox/43.0';
    }

    public function __destruct()
    {
        curl_close($this->ch);
    }

    public function ativaDebug()
    {
        curl_setopt($this->ch, CURLOPT_VERBOSE, true);
        $this->debug = fopen('php://stderr', 'w+');
        curl_setopt($this->ch, CURLOPT_STDERR, $this->debug);
    }
    
    public function logDebug(){
        rewind($this->debug);
        return [
                stream_get_contents($this->debug), 
                $this->requestArgs, 
                http_build_query($this->requestArgs),
                curl_getinfo($this->ch)
            ];
    }

}
