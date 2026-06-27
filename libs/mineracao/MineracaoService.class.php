<?php

abstract class MineracaoService
{
    use SimpleCache;

    protected $texto;
    protected static $instanciaMineradores = [];

    public function __construct($texto)
    {
        $this->texto = $texto;
        $this->configurarAmbiente(); // Método que a classe filha implementa
        
        $hash = md5($this->texto);
        $baseDir = defined('CACHE') ? CACHE : '/tmp';
        $this->setCacheDir($baseDir . '/mineracao/' . $hash);
    }

    abstract protected function configurarAmbiente();

    public function verifica($nome)
    {
        $minerador = self::$instanciaMineradores[$nome] ?? null;
        if (!$minerador)
            return false;

        return $this->cacheVerify($minerador->file) !== false;
    }

    public function executar($nome)
    {
        $minerador = self::$instanciaMineradores[$nome] ?? null;
        if (!$minerador)
            throw new \Exception("Minerador {$nome} não configurado.");

        $cached = $this->cacheVerify($minerador->file);
        if ($cached !== false) {
            return $cached;
        }

        $resultado = $minerador->require($this->texto);
        $this->makeCache($minerador->file, $resultado);
        return $resultado;
    }
}