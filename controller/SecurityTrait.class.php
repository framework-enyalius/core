<?php

trait SecurityTrait
{

    protected function generateCSRF()
    {
        SessionUtil::generateCSRF();
    }

    protected function checkSecurity()
    {

        // Se for POST, PUT ou DELETE, precisa de validação
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE'])) {

            // Tenta pegar o token do POST ou do Header customizado
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

            if (!$this->validateCsrfToken($token)) {
                // Manda pro ClickJogos ou retorna 403 Forbidden
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode(['error' => 'CSRF Token Invalid']);
                exit;
            }
        }
    }

    protected function apiKeyValidation()
    {
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';

        // Podes guardar esta chave num ficheiro .env ou constante
        if ($apiKey === API_KEY) {
            return true; // É o bot, está autorizado e o CSRF é irrelevante
        }
    }
    private function validateCsrfToken($token)
    {
        return true;
        //return (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']);
    }
}