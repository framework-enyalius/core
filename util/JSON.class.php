<?php

/**
 * Classe que permite uma codificação em JSON realizando alguns testes e exibindo as mensagens de texto correto.
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 */
class JSON
{

    /**
     * 
     * @param mixed $value
     * @param int $options
     * @param int $depth
     * @param boolean $utfErrorFlag
     * @return string
     */
    public static function encode($value, $options = 0, $depth = 1024, $utfErrorFlag = false)
    {
        $encoded = json_encode($value, $options, $depth);
        switch (json_last_error()) {
            case JSON_ERROR_NONE:
                return $encoded;
            case JSON_ERROR_DEPTH:
                //throw new JSONErrorException();
                return 'Maximum stack depth (' . $depth . ') exceeded'; // or trigger_error() or throw new Exception()
            case JSON_ERROR_STATE_MISMATCH:
                return 'Underflow or the modes mismatch'; // or trigger_error() or throw new Exception()
            case JSON_ERROR_CTRL_CHAR:
                return 'Unexpected control character found';
            case JSON_ERROR_SYNTAX:
                return 'Syntax error, malformed JSON'; // or trigger_error() or throw new Exception()
            case JSON_ERROR_UTF8:
                $clean = self::utf8ize($value);
                if ($utfErrorFlag) {
                    return 'UTF8 encoding error'; // or trigger_error() or throw new Exception()
                }
                return self::encode($clean, $options, $depth, true);
            default:
                return 'Unknown error'; // or trigger_error() or throw new Exception()
        }
    }

    public static function clean($jsonString)
    {
        if (!is_string($jsonString) || $jsonString === '')
            return '';

        // Remove BOM e trim, não colapsa whitespace (preserva quebras dentro de strings)
        $jsonString = preg_replace('/^\x{FEFF}/u', '', $jsonString);
        $jsonString = trim((string) $jsonString);

        // Remove apenas control-chars que normalmente quebram JSON (exceto \t \n \r)
        $jsonString = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $jsonString);

        // Não aplicar stripslashes/global whitespace collapsing aqui (pode quebrar strings)
        return $jsonString;
    }

    private static function utf8ize($value)
    {
        // aceita string, array ou objeto; garante UTF-8 em strings e recursivamente em arrays/objs
        if (is_string($value)) {
            if (function_exists('mb_check_encoding') && !mb_check_encoding($value, 'UTF-8')) {
                if (function_exists('mb_convert_encoding')) {
                    $converted = @mb_convert_encoding($value, 'UTF-8', 'ISO-8859-1');
                    if ($converted !== false && $converted !== null) return $converted;
                }
            }
            return $value;
        }

        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = self::utf8ize($v);
            }
            return $value;
        }

        if (is_object($value)) {
            foreach ($value as $k => $v) {
                $value->$k = self::utf8ize($v);
            }
            return $value;
        }

        return $value;
    }

    public static function getLastError($asString = FALSE)
    {
        $lastError = \json_last_error();

        if (!$asString)
            return $lastError;

        // Define the errors.
        $constants = \get_defined_constants(TRUE);
        $errorStrings = [];

        foreach ($constants["json"] as $name => $value)
            if (!strncmp($name, "JSON_ERROR_", 11))
                $errorStrings[$value] = $name;

        return isset($errorStrings[$lastError]) ? $errorStrings[$lastError] : FALSE;
    }

    public static function getLastErrorMessage()
    {
        return \json_last_error_msg();
    }

    public static function decode($jsonString, $asArray = false, $depth = 512, $options = JSON_BIGINT_AS_STRING)
    {
        if (!is_string($jsonString) || !$jsonString){
            return null;
        }
        $jsonString = trim( (string) $jsonString);// Garantir que é uma string limpa
   
        $result = \json_decode($jsonString, $asArray, $depth, $options);

        if ($result === null){
            // switch (self::getLastError()) {
            //     case JSON_ERROR_SYNTAX :
            //         // Try to clean json string if syntax error occured
            //         $jsonString = self::clean($jsonString);     
                     
            //         $jsonString = self::repair_unescaped_quotes($jsonString);      
                    
            //         $result = \json_decode($jsonString, $asArray, $depth, $options);
            //         break;

            //     default:
                    return self::extract_and_decode_json($jsonString, $asArray);
            }
            
        return $result;
    }


    private static function extract_and_decode_json(string $text, bool $assoc = true) {
        // encontra primeiro '{' ou '['
        $start = null;
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            if ($text[$i] === '{' || $text[$i] === '[') { $start = $i; break; }
        }
        if ($start === null) return null;

        $inString = false;
        $escape = false;
        $depth = 0;
        $end = null;


        for ($i = $start; $i < $len; $i++) {
            $ch = $text[$i];

            if ($inString) {
                if ($escape) {
                    $escape = false;
                } elseif ($ch === '\\') {
                    $escape = true;
                } elseif ($ch === '"') {
                    $inString = false;
                }
                continue;
            }

            // não em string
            if ($ch === '"') {
                $inString = true;
                continue;
            }

            if ($ch === '{' || $ch === '[') {
                $depth++;
            } elseif ($ch === '}' || $ch === ']') {
                $depth--;
                if ($depth === 0) {
                    $end = $i;
                    break;
                }
            }
        }

        if ($end === null) return null;

        $json = substr($text, $start, $end - $start + 1);

        // limpeza mínima e normalização
        $json = self::clean($json);

        // normaliza para UTF-8 se necessário
        if (function_exists('mb_check_encoding') && function_exists('mb_convert_encoding')) {
            if (!mb_check_encoding($json, 'UTF-8')) {
                $maybe = @mb_convert_encoding($json, 'UTF-8', 'ISO-8859-1');
                if ($maybe !== false && $maybe !== null) $json = $maybe;
            }
        }

        // remove control-chars fora de strings e escapa control-chars dentro de strings
        $json = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $json);
        $json = self::escape_control_chars_in_strings($json);

        
        $obj = @json_decode($json, $assoc ? true : false);
        if ($obj === null) {
            $json = self::repair_unescaped_quotes($json); //Tenta reparar aspas não-escapadas
            $obj = @json_decode($json, $assoc ? true : false);
  
            _LOG::error("err: " . json_last_error_msg() . "\n\nRAW:\n" . $json);
        }
        return $obj;
    }

    private static function escape_control_chars_in_strings(string $s): string {
        $out = '';
        $len = strlen($s);
        $inString = false;
        $escape = false;
        for ($i = 0; $i < $len; $i++) {
            $ch = $s[$i];
            if (!$inString) {
                if ($ch === '"') { $inString = true; $out .= $ch; $escape = false; continue; }
                $out .= $ch;
                continue;
            }
            // dentro de uma string
            if ($escape) {
                $out .= $ch;
                $escape = false;
                continue;
            }
            if ($ch === '\\') { $out .= $ch; $escape = true; continue; }
            if ($ch === '"') { $inString = false; $out .= $ch; continue; }

            $ord = ord($ch);
            if ($ord >= 0 && $ord <= 31) {
                // converte control-chars para escapes JSON seguros
                if ($ch === "\n") $out .= '\\n';
                elseif ($ch === "\r") $out .= '\\r';
                elseif ($ch === "\t") $out .= '\\t';
                else $out .= sprintf('\\u%04x', $ord);
                continue;
            }
            $out .= $ch;
        }
        return $out;
    }


    private static function repair_unescaped_quotes(string $s): string {
        $out = '';
        $len = strlen($s);
        $inString = false;
        $escape = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $s[$i];

            if ($inString) {
                if ($escape) {
                    $out .= $ch;
                    $escape = false;
                    continue;
                }

                if ($ch === '\\') {
                    $out .= $ch;
                    $escape = true;
                    continue;
                }

                if ($ch === '"') {
                    // lookahead: next non-space char
                    $k = $i + 1;
                    while ($k < $len && ctype_space($s[$k])) $k++;
                    $next = $k < $len ? $s[$k] : '';

                    // se for fechamento provável, fecha; caso contrário trata como aspa literal e escapa
                    if ($next === ',' || $next === '}' || $next === ']' ) {
                        $inString = false;
                        $out .= $ch;
                        continue;
                    }

                    // aspa literal não-escapada dentro da string -> escape-a
                    $out .= '\\"';
                    continue;
                }

                // caractere normal dentro da string
                $out .= $ch;
                continue;
            }

            // não está em string
            if ($ch === '"') {
                // início de string (não considerar escapes aqui, pois fora de string não há escape ativo)
                $inString = true;
                $out .= $ch;
                continue;
            }

            $out .= $ch;
        }

        return $out;
    }

}
