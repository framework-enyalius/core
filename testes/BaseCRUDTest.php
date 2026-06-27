<?php

use PHPUnit\Framework\TestCase;

/**
 * Classe base para testes de controladores CRUD com Autenticação Fake no Core do Enyalius.
 */
abstract class BaseCRUDTest extends TestCase
{
    protected $controllerClass;
    protected $controller;

    protected function setUp(): void
    {
        $GLOBALS['ERROS'] = [];
        if (!isset($_SESSION)) {
            $_SESSION = [];
        }
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        parent::setUp();

        if (!defined('BASE_URL')) {
            define('BASE_URL', 'http://localhost/');
        }

        $className = $this->controllerClass;
        $mockClassName = $className . 'TestMock';

        if (!class_exists($mockClassName)) {
            eval ("class $mockClassName extends $className { 
                protected function verificaLogado() { 
                    if (class_exists('Usuario') && property_exists(\$this, 'usuario')) {
                        \$this->usuario = Usuario::logado();
                    }
                    return true; 
                } 
            }");
        }

        // O Usuario() do App será injetado nos testes específicos do app se necessário
        $user = null;
        if (class_exists('Usuario')) {
            $user = new Usuario();
            $user->setID(1);
            if (method_exists($user, 'addPapel')) {
                $user->addPapel('admin');
            }
        }

        // Injeta o usuário mock no cache ANTES de instanciar o controller
        // para que construtores que usam Usuario::logado() funcionem
        if ($user && class_exists('CacheUtil')) {
            CacheUtil::set("USUARIO-LOGADO", $user);
        }

        $this->controller = new $mockClassName();

        // Importante: Inicializa como array vazio para ativar modo de teste no RestController
        if (method_exists($this->controller, 'setTestInput')) {
            $this->controller->setTestInput([]);
        }

        $reflector = new ReflectionObject($this->controller);
        if ($user) {
            if ($reflector->hasProperty('user')) {
                $prop = $reflector->getProperty('user');
                $prop->setAccessible(true);
                $prop->setValue($this->controller, $user);
            }
            if ($reflector->hasProperty('usuario')) {
                $prop = $reflector->getProperty('usuario');
                $prop->setAccessible(true);
                $prop->setValue($this->controller, $user);
            }
        }
    }

    protected function request($method, $id = null, $data = null)
    {
        // Limpa erros globais para evitar vazamento entre requisições no mesmo teste
        $GLOBALS['ERROS'] = [];

        $_SERVER['REQUEST_METHOD'] = $method;
        if ($id !== null) {
            $this->controller->method = $id;
        }

        // Se data for null, usamos array vazio para manter o modo de teste ativo
        if (method_exists($this->controller, 'setTestInput')) {
            $this->controller->setTestInput($data ?? []);
        }

        $response = $this->controller->index();

        if (is_string($response)) {
            return JSON::decode($response, true);
        }

        return $response;
    }

    public function performFullCRUDTest(array $createData, array $updateData, $identifyField = 'id')
    {
        // 1. CREATE
        $resCreate = $this->request('POST', null, $createData);
        if (($resCreate['status'] ?? '') === 'erro') {
            $this->fail("Erro no CREATE: " . ($resCreate['mensagem'] ?? json_encode($resCreate)));
        }
        $this->assertEquals('sucesso', $resCreate['status'] ?? 'erro', "Erro ao criar: " . ($resCreate['mensagem'] ?? 'Sem mensagem'));
        $id = $resCreate['id'] ?? null;
        $this->assertNotEmpty($id);

        // 2. LIST
        $resList = $this->request('GET');
        $this->assertIsArray($resList, "O retorno de LIST deve ser um array.");

        $found = false;
        foreach ($resList as $item) {
            $itemId = is_array($item) ? ($item[$identifyField] ?? null) : $item->getID();
            if ($itemId == $id) {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found, "Item ID $id não encontrado na lista.");

        // 3. LOAD
        $resLoad = $this->request('GET', $id);
        if (($resLoad['status'] ?? '') === 'erro') {
            $this->fail("Erro no LOAD: " . ($resLoad['mensagem'] ?? JSON::encode($resLoad)));
        }
        $loadId = is_array($resLoad) ? ($resLoad[$identifyField] ?? null) : $resLoad->getID();
        $this->assertEquals($id, $loadId);

        // 4. UPDATE
        $resPut = $this->request('PUT', $id, $updateData);
        if (($resPut['status'] ?? '') === 'erro') {
            $this->fail("Erro no UPDATE: " . ($resPut['mensagem'] ?? JSON::encode($resPut)));
        }
        $this->assertEquals('sucesso', $resPut['status'] ?? 'erro');

        // 5. DELETE
        $resDelete = $this->request('DELETE', $id);
        $this->assertEquals('sucesso', $resDelete['status'] ?? 'erro');

        // 6. VERIFY
        $resVerify = $this->request('GET', $id);
        $this->assertEquals('erro', $resVerify['status'] ?? 'sucesso');
    }
}
