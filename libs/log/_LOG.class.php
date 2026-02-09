<?php

use core\libs\log\EnyLOG;

/**
 * Classe util para os principais logs no sistema
 * 
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 */
class _LOG
{

    private static $logger = null;

    private static function iniciaLogger()
    {
        if (self::$logger == null) {
            self::$logger = new EnyLOG();
        }
    }

    /**
     * Log Message in file and send mail
     * 
     * @param mixed $message
     * @return void
     */
    public static function fatalError($message)
    {
        self::iniciaLogger();
        self::$logger->error($message);
    }

    public static function info($message, ...$extras)
    {
        self::iniciaLogger();
        self::$logger->log("INFO", $message, ...$extras);
    }

    public static function error($message, ...$extras)
    {
        self::iniciaLogger();
        self::$logger->error($message);
    }

    public static function warning($message, ...$extras)
    {
        self::iniciaLogger();
        self::$logger->warning($message);
    }

    public static function put($message, $file)
    {
        self::iniciaLogger();
        self::$logger->put($message, $file);
    }

    public static function getErros($contexto = 'frontend')
    { //Repensar se tem contextos diferentes
        self::iniciaLogger();
        return self::$logger->getFrontEndErrors();
    }

}
