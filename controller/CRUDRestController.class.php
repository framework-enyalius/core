<?php

/**
 * Controlador base para operações de CRUD RESTful automáticas.
 * 
 * Ao herdar desta classe, o controlador ganha automaticamente as 
 * operações de Listar, Carregar, Criar, Atualizar e Deletar 
 * baseadas no DTO informado.
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>, Antigravity
 * @package core.controller
 */
abstract class CRUDRestController extends RestController
{
    /** @var string Nome da classe DTO (ex: 'Projeto') */
    protected $dtoClass;

    /** @var string Nome amigável da entidade para mensagens de erro */
    protected $entidadeNome;

    /**
     * Define qual DTO este controlador gerencia.
     */
    public function __construct($dtoClass, $entidadeNome = null)
    {
        parent::__construct();
        $this->dtoClass = $dtoClass;
        $this->entidadeNome = $entidadeNome ?? $dtoClass;
    }

    /**
     * GET /api/...
     * Lista todos os registros
     */
    protected function _get()
    {
        return $this->read();
    }

    /**
     * GET /api/.../:id
     * Carrega um registro específico
     */
    protected function _load(int $id)
    {
        return $this->read($id);
    }

    /**
     * POST /api/...
     * Cria um novo registro
     */
    protected function _post()
    {
        return $this->create();
    }

    /**
     * PUT /api/.../:id
     * Atualiza um registro existente
     */
    protected function _put($id = null)
    {
        return $this->update($id);
    }

    /**
     * DELETE /api/.../:id
     * Remove um registro
     */
    protected function _delete($id = null)
    {
        return $this->delete($id);
    }

    /**
     * CRUD: Read
     * Implementa o carregamento de um ou todos os registros
     */
    public function read($id = null)
    {
        $class = $this->dtoClass;
        if ($id === null) {
            return $this->response200($class::getList());
        }

        try {
            $obj = $class::getOne($id);
            if (!$obj) {
                return $this->responseError("{$this->entidadeNome} não encontrado(a)", 404);
            }
            return $this->response200($obj);
        } catch (Exception $e) {
            return $this->responseError("{$this->entidadeNome} não encontrado(a)", 404, $e->getMessage());
        }
    }

    /**
     * CRUD: Create
     * Implementa a criação de um novo registro
     */
    public function create()
    {
        $dados = $this->dadosEntrada();
        try {
            $class = $this->dtoClass;
            /** @var DTOInterface $obj */
            $obj = new $class();

            $obj->setArrayDados($dados);
            $obj->validar();

            // Validação básica: se o DTO registrou erros
            if (isset($GLOBALS['ERROS']) && !empty($GLOBALS['ERROS'])) {
                return $this->responseError(array_shift($GLOBALS['ERROS']), 400);
            }

            $res = $obj->save(true);
            if ($res) {
                return $this->response(['status' => 'sucesso', 'id' => $obj->getID()], 201);
            }
            return $this->tratarErroSalvamento($obj);

        } catch (Exception $e) {
            return $this->responseError("Erro ao criar {$this->entidadeNome}: " . $e->getMessage(), 500);
        }
    }

    /**
     * CRUD: Update
     * Implementa a atualização de um registro existente
     */
    public function update($id)
    {
        if (!$id) {
            return $this->responseError('ID não informado para atualização', 400);
        }

        try {
            $class = $this->dtoClass;
            /** @var DTOInterface $obj */
            $obj = $class::getOne($id);

            if (!$obj) {
                return $this->responseError("{$this->entidadeNome} não encontrado(a) para atualização", 404);
            }

            $obj->setArrayDados($this->dadosEntrada());
            $obj->validar();

            // Validação básica
            if (isset($GLOBALS['ERROS']) && !empty($GLOBALS['ERROS'])) {
                return $this->responseError(array_shift($GLOBALS['ERROS']), 400);
            }

            if ($obj->save(true)) {
                return $this->response200(['status' => 'sucesso', 'mensagem' => "{$this->entidadeNome} atualizado(a) com sucesso"]);
            }
            return $this->tratarErroSalvamento($obj);
        } catch (Exception $e) {
            return $this->responseError("Erro ao atualizar {$this->entidadeNome}: " . $e->getMessage(), 500);
        }
    }

    /**
     * CRUD: Delete
     * Implementa a exclusão de um registro
     */
    public function delete($id)
    {
        if (!$id) {
            return $this->responseError('ID não informado para exclusão', 400);
        }

        try {
            $class = $this->dtoClass;
            /** @var DTOInterface $obj */
            $obj = $class::getOne($id);

            if (!$obj) {
                return $this->responseError("{$this->entidadeNome} não encontrado(a) para exclusão", 404);
            }

            if ($obj->delete()) {
                return $this->response200(['status' => 'sucesso', 'mensagem' => "{$this->entidadeNome} excluído(a) com sucesso"]);
            }

            return $this->responseError("Não foi possível excluir {$this->entidadeNome}. Verifique se existem dependências.", 500);
        } catch (Exception $e) {
            return $this->responseError("Erro ao excluir {$this->entidadeNome}: " . $e->getMessage(), 500);
        }
    }

    /**
     * Centraliza o tratamento de erros de persistência
     */
    protected function tratarErroSalvamento($obj)
    {
        $msg = "Erro de persistência no banco de dados para {$this->entidadeNome}.";
        if (!empty($obj->getErros())) {
            $erros = $obj->getErros();
        } else {
            $erros = _LOG::getErros();

            if (!empty($erros)) {
                $ultimoErro = end($erros);
                $erroEfetivo = is_array($ultimoErro) ? ($ultimoErro[0] ?? $ultimoErro) : $ultimoErro;

                if ($erroEfetivo instanceof PDOException) {
                    $msg = 'Erro de banco de dados: ' . $erroEfetivo->getMessage();
                } elseif (is_string($erroEfetivo)) {
                    $msg = $erroEfetivo;
                }
            }
        }

        return $this->responseError($msg, 500, $erros);
    }
}
