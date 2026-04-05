<?php

/**
 * Description of DebugUtil
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package 
 */
class DebugUtil
{

    private static function getContext()
    {
        // 1. Prioridade absoluta: Terminal / PHPUnit
        if (PHP_SAPI === 'cli') {
            return 'cli';
        }

        // 2. Verifica se o controller já setou JSON nos headers
        if (function_exists('headers_list')) {
            $headers = headers_list();
            foreach ($headers as $header) {
                if (stripos($header, 'Content-Type: application/json') !== false) {
                    return 'json';
                }
            }
        }

        // 3. Padrão para navegação comum
        return 'html';
    }
    public static function show($misc)
    {
        $pilha = debug_backtrace();
        $fileInfo = $pilha[1]['file'] . ':' . $pilha[1]['line'];
        $type = !is_string($misc) && is_callable($misc) ? "Callable" : ucfirst(gettype($misc));
        $varName = self::varName($pilha[1]['line'], $pilha[1]['file']);

        $context = self::getContext();

        // Caso 1: Console (PHPUnit / CLI) -> Uso de fwrite para evitar interceptação
        if ($context === 'cli') {
            $out = PHP_EOL . ">>> [DEBUG CLI] {$fileInfo}" . PHP_EOL;
            $out .= "{$varName} ({$type}): " . print_r($misc, true) . PHP_EOL;
            fwrite(STDERR, $out);
            return;
        }

        // Caso 2: API (JSON) -> Saída de texto limpa para não quebrar o JSON parse
        if ($context === 'json') {
            // Aqui você pode decidir entre fwrite no log ou um echo simples 
            // (mas o echo pode quebrar o JSON se não for capturado pelo buffer)
            $out = " [DEBUG JSON] {$fileInfo} -> {$varName}: " . print_r($misc, true);
            error_log($out); // Uma opção segura é mandar pro log do servidor
            return;
        }

        // Caso 3: Navegador (HTML) -> O seu estilo original
        echo '<pre style="position:relative; z-index:999999; border:1px dashed red; background-color: #cfc;">';
        echo '*' . $fileInfo . ': <span style="color:red">' . $pilha[1]['line'] . '</span>: ' . $varName . '(' . $type . ") = <strong>";
        echo PHP_EOL . print_r($misc, true);
        echo '</strong></pre>';
    }

    private static function varName($line, $file)
    {
        $vLine = file($file);
        $fLine = $vLine[$line - 1];
        preg_match("#\\$(\w+)#", $fLine, $match);
        //ver de usar o yeld com iteratora
        return isset($match[0]) ? $match[0] : 'LITERAL';
    }

    public static function showCode($misc)
    {
        $context = self::getContext();

        if ($context == 'cli') {
            fwrite(STDERR, $misc);

        } else {

            echo '<pre><code>';
            echo $misc;
            echo '</code></pre>';
        }
    }

    public static function remoteShow($misc)
    {
        ob_start();
        self::show($misc);
        $result = ob_get_clean();
        // MailUtil::debugMail($from, $dest, $title, $message);
    }

}
