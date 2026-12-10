<?php

/**
 * Description of ErrorEnvelopeGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class ErrorEnvelopeGenerator
{
    /**
     * @param  string[]  $errorCodes
     * @param  array<int|string, string>  $errors
     */
    public static function generate(array $errorCodes, array $errors): array
    {
        return [
            'success' => false,
            'data' => [],
            'errors' => $errors,
            'warnings' => [],
            'info' => [],
            'messageCodes' => [],
            'errorCodes' => $errorCodes,
            'warningCodes' => [],
            'infoCodes' => [],
        ];
    }
}
