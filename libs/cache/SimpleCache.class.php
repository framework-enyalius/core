<?php

trait SimpleCache{
    private $_cacheDir = CACHE;

    public function setCacheDir($cache){
        $this->_cacheDir = $cache;
    }

    public function getCacheDir() {
        return $this->_cacheDir;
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

        // Busca em todo o diretório pai CACHE usando find
        $output = [];
        $cmd = "find " . escapeshellarg(CACHE) . " -type f -name " . escapeshellarg($md5Key);
        exec($cmd, $output);

        if (!empty($output)) {
            $oldFile = trim($output[0]);
            if (file_exists($oldFile) && realpath($oldFile) !== realpath($file)) {
                $conteudo = file_get_contents($oldFile);
                // Salva no diretório atual de cache
                $this->makeCache($key, $conteudo);
                // Remove do local anterior (move)
                unlink($oldFile);
                $oldKeyFile = $oldFile . '_key';
                if (file_exists($oldKeyFile)) {
                    unlink($oldKeyFile);
                }
                return $conteudo;
            }
        }

        return false;
    }

    public function cacheDelete($key){
        $md5Key = md5($key);
        $output = [];
        $cmd = "find " . escapeshellarg(CACHE) . " -type f \( -name " . escapeshellarg($md5Key) . " -o -name " . escapeshellarg($md5Key . "_key") . " \)";
        exec($cmd, $output);
        foreach ($output as $file) {
            $file = trim($file);
            if (file_exists($file)) {
                unlink($file);
            }
        }
    }

    public function makeCache($key, $value){
        $this->iniciaCache();

        $md5Key = md5($key);
        file_put_contents($this->_cacheDir . '/' .$md5Key, $value);
        file_put_contents($this->_cacheDir . '/' .$md5Key . '_key', $key);
    }
}