<?php

/**
 * Description of StringUtil
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0
 * @package 
 */
abstract class StringUtil
{
    
    protected static $charMap = array(
        'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ç' => 'C',
        'É' => 'E', 'Ê' => 'E', 'Ì' => 'I', 'Í' => 'I',  
        'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ő' => 'O',
        'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ç' => 'c',
        'é' => 'e', 'ê' => 'e', 
        'í' => 'i', 'ñ' => 'n', 
        'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 
        'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ű' => 'u'

     
    );

    public static function toUnderscore($input)
    {
        preg_match_all('!([A-Z][A-Z0-9]*(?=$|[A-Z][a-z0-9])|[A-Za-z][a-z0-9]+)!', $input, $matches);
        $ret = $matches[0];
        foreach ($ret as &$match) {
            $match = $match == strtoupper($match) ? strtolower($match) : lcfirst($match);
        }
        return implode('_', $ret);
    }

    /**
     * Convert strings with underscores into CamelCase
     *
     * @param    string    $string    The string to convert
     * @param    bool    $first_char_caps    camelCase or CamelCase
     * @return    string    The converted string
     *
     */
    public static function toCamelCase($string, $first_char_caps = false)
    {
        if ($first_char_caps == true) {
            $string[0] = strtoupper($string[0]);
        }
        $func = create_function('$c', 'return strtoupper($c[1]);');
        return preg_replace_callback('/_([a-z])/', $func, $string);
    }
    
    public static function replaceByDictionary($string, $dicionario){
        $aux = str_replace('_', ' ', $string);
        foreach ($dicionario as $str => $strSub) {
            $aux = str_replace($str, $strSub, $aux);
        }
        return $aux;
    }
    
    /**
     * Função que remove acentuação das palavras exemplo.
     * função => funcao
     * 
     * @param String $string
     * @return String
     */
    public static function removeAcentuacao($string){
        return strtr($string, self::$charMap);
    }
    
    public static function extractLenght($stringCompleta, $textoSearch, $end = 1)
    {
        $pos = stripos($stringCompleta, $textoSearch);
        $str = substr($stringCompleta, $pos, strlen($textoSearch)+$end);
        $strRemove = str_replace($textoSearch, '', $str);
        $unit = trim($strRemove); // remove whitespaces
        return $unit;
    }

}
