<?php

trait SimpleCache{
    private $_cacheDir = CACHE;
    private $_fallbackCacheDirs = [];

    public function setCacheDir($cache){
        $this->_cacheDir = $cache;
    }

    public function getCacheDir() {
        return $this->_cacheDir;
    }

    public function setFallbackCacheDirs(array $dirs) {
        $this->_fallbackCacheDirs = $dirs;
    }

    public function getFallbackCacheDirs() {
        return $this->_fallbackCacheDirs;
    }
    
    public function iniciaCache(){
        if(!file_exists($this->_cacheDir)){
            mkdir($this->_cacheDir, 0755, true);
        }
    }

    public function cacheVerify($key){
        $this->iniciaCache();
        $md5Key = md5($key);
        $file = $this->_cacheDir . '/' . $md5Key;
        if(file_exists($file)){
            return file_get_contents($file);
        }

        // Busca nos diretórios alternativos/fallbacks de cache em tempo de execução
        if (!empty($this->_fallbackCacheDirs)) {
            foreach ($this->_fallbackCacheDirs as $dir) {
                $fileAnterior = $dir . '/' . $md5Key;
                $keyFileAnterior = $dir . '/' . $md5Key . '_key';
                if (file_exists($fileAnterior)) {
                    $conteudo = file_get_contents($fileAnterior);
                    // Salva no diretório atual de cache
                    $this->makeCache($key, $conteudo);
                    // Remove do local anterior (move)
                    unlink($fileAnterior);
                    if (file_exists($keyFileAnterior)) {
                        unlink($keyFileAnterior);
                    }
                    return $conteudo;
                }
            }
        }

        return false;
    }

    public function makeCache($key, $value){
        $this->iniciaCache();

        $md5Key = md5($key);
        file_put_contents($this->_cacheDir . '/' .$md5Key, $value);
        file_put_contents($this->_cacheDir . '/' .$md5Key . '_key', $key);
    }
}