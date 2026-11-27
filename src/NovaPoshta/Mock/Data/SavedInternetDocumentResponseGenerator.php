<?php

/**
 * Description of SavedInternetDocumentResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class SavedInternetDocumentResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
            'CostOnSite' => 85,
            'EstimatedDeliveryDate' => '29.11.2026',
            'IntDocNumber' => '20450123456789',
            'TypeDocument' => 'InternetDocument',
        ], $data);
    }
}
