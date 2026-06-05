<?php

abstract class ArquivoBase
{
    use MagicData;
    protected $movido = false;
    
    protected $nome;

    protected $tipo;

    /**
     * 1 - Salvo em diretorio
     * 2 - Salvo em Bytes
     * 3 - Salvo como large object
     * @var int 
     */
    protected $_system = 1;

    /**
     * Método que move o arquivo enviado para um determinado diretório.
     * 
     * @param string $diretorio - diretorio para onde será movido o arquivo
     * @param string $nome - nome do arquivo
     */
    public abstract function mover($diretorio, $nome = false);

    public function getNome()
    {
        return $this->nome;
    }

    public function gerarBase64()
    {
        $conteudo = file_get_contents($this->getArquivo());
        return base64_encode($conteudo);
    }

    /**
     * Retorna o mime/type do arquivo
     * 
     * @return string Mime do arquivo
     */
    public function getTipo()
    {
        return $this->tipo;
    }

    public function getMimeType()
    {
        return $this->getTipo();
    }

}