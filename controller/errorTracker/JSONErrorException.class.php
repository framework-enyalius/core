<?php

/* 
 * Copyright (c) 2018, marcio
 * All rights reserved.
 *
 * Redistribution and use in source and binary forms, with or without
 * modification, are permitted provided that the following conditions are met:
 *
 * * Redistributions of source code must retain the above copyright notice, this
 *   list of conditions and the following disclaimer.
 * * Redistributions in binary form must reproduce the above copyright notice,
 *   this list of conditions and the following disclaimer in the documentation
 *   and/or other materials provided with the distribution.
 *
 * THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS"
 * AND ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE
 * IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE
 * ARE DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT HOLDER OR CONTRIBUTORS BE
 * LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR
 * CONSEQUENTIAL DAMAGES (INCLUDING, BUT NOT LIMITED TO, PROCUREMENT OF
 * SUBSTITUTE GOODS OR SERVICES; LOSS OF USE, DATA, OR PROFITS; OR BUSINESS
 * INTERRUPTION) HOWEVER CAUSED AND ON ANY THEORY OF LIABILITY, WHETHER IN
 * CONTRACT, STRICT LIABILITY, OR TORT (INCLUDING NEGLIGENCE OR OTHERWISE)
 * ARISING IN ANY WAY OUT OF THE USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE
 * POSSIBILITY OF SUCH DAMAGE.
 */
/**
 * Exceção gerada pela classe view ao encodar um JSON.
 *
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 * @package core.controller.errorTracker
 * @version 1.0.0
 */
class JSONErrorException extends Exception
{

    /**
     * 
     * @param  $e JsonError
     * @param mixed $valor
     */
    public function __construct($e, $valor)
    {
        switch ($e) {
            case JSON_ERROR_NONE:
                $erro = ' - No errors';
            break;
            case JSON_ERROR_DEPTH:
                $erro = ' - Maximum stack depth exceeded';
            break;
            case JSON_ERROR_STATE_MISMATCH:
                $erro = ' - Underflow or the modes mismatch';
            break;
            case JSON_ERROR_CTRL_CHAR:
                $erro = ' - Unexpected control character found';
            break;
            case JSON_ERROR_SYNTAX:
                $erro = ' - Syntax error, malformed JSON';
            break;
            case JSON_ERROR_UTF8:
                $erro = ' - Malformed UTF-8 characters, possibly incorrectly encoded';
            break;
            default:
                $erro = ' - Unknown error';
            break;
        }
  
        ob_start();
  //      print_r($valor);
        $result = ob_get_clean();
     
        _LOG::error('Erro ' . $erro . ' ao processar JSON ##' . $result);
//        ds($erro, $valor);

    }


}

