<?php

abstract class MineracaoService
{
    protected $texto;
    protected $diretorio;
    protected static $instanciaMineradores = [];

    public function __construct($texto)
    {
        $this->texto = $texto;
        $this->configurarAmbiente(); // Método que a classe filha implementa
        $this->prepararCache();
    }

    abstract protected function configurarAmbiente();

    protected function prepararCache()
    {
        $hash = md5($this->texto);
        // Usa constante do projeto ou define um padrão
        $baseDir = defined('CACHE') ? CACHE : '/tmp';
        $this->diretorio = $baseDir . '/mineracao/' . $hash . '/';

        if (!file_exists($this->diretorio)) {
            mkdir($this->diretorio, 0775, true);
        }
    }

    public function verifica($nome)
    {
        $minerador = self::$instanciaMineradores[$nome] ?? null;
        if (!$minerador)
            return false;

        return file_exists($this->diretorio . $minerador->file);
    }

    public function executar($nome)
    {
        $minerador = self::$instanciaMineradores[$nome] ?? null;
        if (!$minerador)
            throw new \Exception("Minerador {$nome} não configurado.");

        $caminho = $this->diretorio . $minerador->file;
        if (file_exists($caminho))
            return file_get_contents($caminho);

        $resultado = $minerador->require($this->texto);
        file_put_contents($caminho, $resultado);
        return $resultado;
    }
}