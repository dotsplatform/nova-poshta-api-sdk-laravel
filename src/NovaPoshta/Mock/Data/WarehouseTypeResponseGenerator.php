<?php

/**
 * Description of WarehouseTypeResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class WarehouseTypeResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Ref' => 'f9316480-5f2d-425d-bc2c-ac7cd29decf0',
            'Description' => 'Поштомат',
            'DescriptionRu' => 'Почтомат',
        ], $data);
    }
}
