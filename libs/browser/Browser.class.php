<?php

/**
 * Classe que permite navegar em outros sistemas.
 * 
 * @autor Marcio Bigolin
 */
class Browser
{

    /**
     * @var CurlResourse
     */
    private $ch;
    private $options;
    private $requestArgs;
    private $header;
    private $result;
    private $body;
    private $cookieFile;
    private $url = false;

    public function __construct()
    {
        $this->cookieFile = $this->geraArquivoCookie();
        $this->ch = curl_init();

        if (FALSE === $this->ch) {
            throw new Exception('failed to initialize');
        }

        $headers = array("Content-Type:multipart/form-data",
            "Location:https://sia.ifrs.edu.br/aplicacoes/frame/index.php"); // cURL headers for file uploading

        $agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:43.0) Gecko/20100101 Firefox/43.0';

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
            CURLOPT_USERAGENT => $agent,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_FOLLOWLOCATION => 1,
            CURLOPT_UNRESTRICTED_AUTH => 1
        );
    }

    public function requisita($url = false)
    {
        if (!empty($url)) {
            $this->setUrl($url);
        }

        curl_setopt_array($this->ch, $this->options);
        $result = curl_exec($this->ch);
        if (FALSE === $result) {
            throw new Exception(curl_error($this->ch), curl_errno($this->ch));
        }
        $headerSize = curl_getinfo($this->ch, CURLINFO_HEADER_SIZE);
        $this->header = substr($result, 0, $headerSize);
        echo $headerSize, '  = ', strlen($result);
        $this->result = substr($result, $headerSize, strlen($result) - $headerSize - 1);
    }

    public function setRequestArray($array)
    {
        $this->options[CURLOPT_POSTFIELDS] = $array;
    }

    public function setUrl($url)
    {
        /* if(filter_var($url, FILTER_SANITIZE_URL)){
          throw new Exception("URL Inválida", 1);
          } */
        $this->url = $url;
        $this->options[CURLOPT_URL] = $url;
    }

    public function getBodyCode()
    {
        
    }

    public function getBodyResult()
    {
        
    }

    public function getHeader()
    {
        return $this->header;
    }

    public function getResult()
    {
        return $this->result;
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

    private function geraArquivoCookie()
    {
        return '/tmp/cookie' . md5(uniqid()) . '.txt';
    }

    public function __destruct()
    {
        curl_close($this->ch);
    }

}
