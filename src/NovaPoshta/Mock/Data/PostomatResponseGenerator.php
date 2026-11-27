<?php

/**
 * Description of PostomatResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class PostomatResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return WarehouseResponseGenerator::generate(array_merge([
            'SiteKey' => '1001',
            'Description' => 'Поштомат "Нова Пошта" №1001: вул. Хрещатик, 22',
            'ShortAddress' => 'Київ, Хрещатик, 22',
            'TypeOfWarehouse' => 'f9316480-5f2d-425d-bc2c-ac7cd29decf0',
            'CategoryOfWarehouse' => 'Postomat',
            'Ref' => '7b422fc3-e1b8-11e3-8c4a-0050568002cf',
            'Number' => '1001',
            'WarehouseIndex' => '11/1001',
            'TotalMaxWeightAllowed' => '20',
            'PlaceMaxWeightAllowed' => '20',
            'MaxDeclaredCost' => '29000',
            'SendingLimitationsOnDimensions' => [
                'Width' => 40,
                'Height' => 30,
                'Length' => 60,
            ],
            'ReceivingLimitationsOnDimensions' => [
                'Width' => 40,
                'Height' => 30,
                'Length' => 60,
            ],
        ], $data));
    }
}
