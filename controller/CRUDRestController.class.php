<?php

/**
 * Controlador base para operações de CRUD RESTful automáticas.
 * 
 * Ao herdar desta classe, o controlador ganha automaticamente as operações
 * de Listar, Carregar, Criar, Atualizar e Deletar baseadas no DTO informado.
 * 
 * @author Antigravity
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
        $class = $this->dtoClass;
        return $this->response200($class::getList());
    }

    /**
     * GET /api/.../:id
     * Carrega um registro específico
     */
    protected function _load(int $id)
    {
        try {
            $class = $this->dtoClass;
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
     * POST /api/...
     * Cria um novo registro
     */
    protected function _post()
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
     * PUT /api/.../:id
     * Atualiza um registro existente
     */
    protected function _put($id = null)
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
     * DELETE /api/.../:id
     * Remove um registro
     */
    protected function _delete($id = null)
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
