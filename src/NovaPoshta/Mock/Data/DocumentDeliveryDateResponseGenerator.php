<?php

/**
 * Description of DocumentDeliveryDateResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class DocumentDeliveryDateResponseGenerator
{
    public static function generate(string $deliveryDate = '2026-11-28 18:00:00.000000'): array
    {
        return [
            'DeliveryDate' => [
                'date' => $deliveryDate,
                'timezone_type' => 3,
                'timezone' => 'Europe/Kiev',
            ],
        ];
    }
}
