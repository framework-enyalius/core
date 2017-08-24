<?php

/**
 * A implementação da classe AES é baseada na documentação oficial disponibilizada em 
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 */
class Aes
{

    private $key;
    private $crypto;
    private $iv;//Vetor de inicialização deve ser o mesmo para criptografar e decriptografar

    public function __construct($key = LOGIN_CHAVE)
    {
        $this->key = hash('sha256', $key);
        $this->crypto = defined('CRYPTO')?CRYPTO : "AES-256-CBC"; 
        $this->iv = openssl_random_pseudo_bytes(16);
    }
    
 
    /**
     * 
     * @param type $valor
     * @return type
     */
    public function crypt($valor)
    {
        $output = openssl_encrypt($valor, $this->crypto, $this->key, 0, $this->iv);
        return base64_encode($output);
    }

    public function decrypt($cript)
    {
        return openssl_decrypt(base64_decode($cript), $this->crypto, $this->key, 0, $this->iv);
    }

}
