<?php

/**
 * Description of InsertedScanSheetResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class InsertedScanSheetResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Ref' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
            'Number' => '105-00012345',
            'Date' => '2026-12-10 20:47:33',
            'Errors' => [],
            'Success' => [
                [
                    'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
                    'Number' => '20450123456789',
                ],
            ],
            'Warnings' => [],
            'Data' => [
                'Errors' => [],
                'Warnings' => [],
                'Success' => [
                    [
                        'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
                        'Number' => '20450123456789',
                    ],
                ],
            ],
        ], $data);
    }
}
