<?php

/**
 * Classe estatica que facilita a manipulação do webService do moodle
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @version 1.0.0 06/07/2020
 */
class MoodleUtil
{

    /**
     * Token que permite sucessivas consultas ao web service do moodle
     * 
     * @var String
     */
    public static $token = false;

    /**
     *
     * @var String 
     */
    public static $site = 'https://moodle.canoas.ifrs.edu.br';

    public static function geraToken($usuario, $senha)
    {
        $url = self::$site . '/login/token.php';
        $url .= '?username=' . $usuario . '&password=' . $senha . '&service=moodle_mobile_app';
        return json_decode(file_get_contents($url));
    }

    /**
     * 
     * 
     * @param String $servico
     * @param Array(optional) $extras
     * @param String(optional) $token 
     * @return stdObject Objeto de retorno do serviço
     */
    public static function requisita($servico, $extras = '', $token = false)
    {
        $server = isset($_SESSION['moodleServer']) ? $_SESSION['moodleServer'] : self::$site;

        $extrasOK = self::preparaUrlExtras($extras);

        $tokenOK = $token ? $token : self::$token;
        $url = $server . '/webservice/rest/server.php?wsfunction=' . $servico . $extrasOK . '&wstoken=' . $tokenOK . '&moodlewsrestformat=json';
        return json_decode(file_get_contents($url));
    }

    private static function preparaUrlExtras($extras)
    {
        if (is_array($extras)) {
            $retorno = '';
            foreach ($extras as $variavel => $valor) {
                if (is_array($valor)) {                   
                    $retorno = self::processaArray($valor, $variavel, $retorno);
                }else {
                   $retorno .= '&' . $variavel . '=' . $valor; 
                }
            }
            return $retorno;
        }
        return $extras;
    }
    
    private static function processaArray($array, $variavelMae, $retorno = '')
    {
        foreach ($array as $variavel => $valor) {
            if (is_array($valor)) {
                $this->processaArray($valor, $variavel, $retorno);
            } else {
                $retorno .= '&' . $variavelMae . '['.$variavel.']=' . $valor;
            }
        }
        return $retorno;
    }

}
