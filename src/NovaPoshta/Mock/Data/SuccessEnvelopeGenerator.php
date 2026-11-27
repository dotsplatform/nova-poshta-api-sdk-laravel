<?php

/**
 * Description of SuccessEnvelopeGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class SuccessEnvelopeGenerator
{
    public static function generate(array $dataItems, ?int $totalCount = null, array $warningCodes = []): array
    {
        return [
            'success' => true,
            'data' => $dataItems,
            'errors' => [],
            'warnings' => [],
            'info' => [
                'totalCount' => $totalCount ?? count($dataItems),
            ],
            'messageCodes' => [],
            'errorCodes' => [],
            'warningCodes' => $warningCodes,
            'infoCodes' => [],
        ];
    }
}
