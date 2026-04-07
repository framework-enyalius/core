<?php
/**
 * Trait com gets e sets mágicos para os DTOs
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0.0
 */
trait MagicData
{
    private $_notSetAlowed = [];
    protected $_modifiedFields = [];

    /**
     * Método mágico get que permite acesso direto a uma propriedade do objeto 
     * 
     * OBS: São super protegidas propriedades que começarem pelo underscore $_propriedade
     * 
     * OBS2: Caso tenha um método getPropriedade() a mesma será usada para acesso a propriedade
     *
     * @param string $name
     * @return void
     */
    public function __get($name)
    {
        //Se existir getObjeto
        $method = 'get' . ucfirst($name);
        if (method_exists($this, $method)) {
            return $this->{$method}();
        }

        if (property_exists($this, $name) && $name[0] != '_') {
            return $this->{$name};
        }
        throw new \Error(
            'Undefined property via __get(): ' . $name . ' in class ' . get_class($this)
        );
    }

    /**
     * Set mágico que permite acesso direto a uma propriedade do objeto 
     * 
     * OBS: São super protegidas propriedades que começarem pelo underscore $_propriedade
     * 
     * OBS2: Caso tenha um método setPropriedade() a mesma será usada para acesso a propriedade
     *
     * @param string $name
     * @param mixed $value
     */
    public function __set($name, $value)
    {
        $realPrivate = $this->_notSetAlowed;
        if (!in_array($name, $realPrivate) && $name[0] != '_') {
            $metodoName = 'set' . ucfirst($name);
            if (method_exists($this, $metodoName)) {
                $ret = $this->{$metodoName}($value);
                $this->_modifiedFields[$name] = true;
                return $ret;
            }
            if (
                property_exists($this, $name) ||
                $this->permitePropriedadesDinamicas($this)
            ) {
                $this->{$name} = $value;
                $this->_modifiedFields[$name] = true;
            }
            return $this;
        }
        throw new \Error(
            'Undefined property via __set(): ' . $name . ' in class ' . get_class($this)
        );
    }


    private function permitePropriedadesDinamicas(object $objeto): bool
    {
        // stdClass sempre permite propriedades dinâmicas
        if ($objeto instanceof stdClass) {
            return true;
        }

        $reflexao = new ReflectionClass($objeto);

        // Verifica se a classe tem o atributo #[AllowDynamicProperties]
        if ($reflexao->getAttributes(AllowDynamicProperties::class)) {
            return true;
        }

        // Em PHP >= 8.2, isso retornaria falso para classes normais.
        return false;
    }

    /**
     * Método que permite usar get e set mágico mesmo 
     * usando sintaxe de get e set do Javinha
     *
     * @param string $metodo
     * @param mixed $args
     * @return void
     */
    public function __call($metodo, $args)
    {
        if (preg_match('/^(set|get|is)([A-Z].*)$/', $metodo, $matches)) {
            $prefix = $matches[1];
            $prop = lcfirst($matches[2]);

            if (property_exists($this, $prop) && $prop[0] != '_') {
                if ($prefix === 'set') {
                    $this->{$prop} = $args[0];
                    $this->_modifiedFields[$prop] = true;
                    return $this;
                } else {
                    return $this->{$prop};
                }
            }
        }

        throw new \BadMethodCallException(
            'Undefined method via __call(): ' . $metodo . ' in class ' . get_class($this)
        );
    }
}