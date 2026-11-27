<?php

/**
 * Description of DocumentPriceResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class DocumentPriceResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'AssessedCost' => 500,
            'Cost' => 90,
            'CostRedelivery' => 30,
        ], $data);
    }
}
