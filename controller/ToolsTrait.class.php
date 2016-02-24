<?php

namespace core\controller;

/**
 * Description of ToolsTrait
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package 
 */
trait ToolsTrait
{

    /**
     * Método que executa a tool gerador de CRUD.
     * 
     * Vale lembrar que o submodulo tools não for clonado esse método não tem serventia.[
     */
    public function geradorDeCrud()
    {
        if (DEBUG) {
            $this->view->setRenderizado();
            include(CORE . '../tools/geradorDeCrud.php');
        } else {
            $this->paginaNaoEncontrada();
        }
    }

    /**
     * Método que executa a tool gerador de relatório
     * 
     * Vale lembrar que o submodulo tools não for clonado esse método não tem serventia.
     */
    public function geradorDeRelatorio()
    {
        $this->carregaTool('GeradorDeRelatorio');
    }

    /**
     * Método que executa a tool gerador de relatório
     * 
     * Vale lembrar que o submodulo tools não for clonado esse método não tem serventia.
     */
    public function viewUpdater()
    {
        $this->carregaTool('GeradorDeRelatorio');
    }

    private function carregaTool($class)
    {
        if (DEBUG) {
            $this->view->setRenderizado();
            include(CORE . '../tools/' . $class . '.class.php');
            new $class();
        } else {
            $this->paginaNaoEncontrada();
        }
    }

}
