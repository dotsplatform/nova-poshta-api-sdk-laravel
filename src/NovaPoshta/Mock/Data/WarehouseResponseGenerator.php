<?php

/**
 * Description of WarehouseResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class WarehouseResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'SiteKey' => '1',
            'Description' => 'Відділення №1: вул. Пирогівський шлях, 135',
            'ShortAddress' => 'Київ, Пирогівський шлях, 135',
            'TypeOfWarehouse' => '9a68df70-0267-42a8-bb5c-37f427e36ee4',
            'CategoryOfWarehouse' => 'Branch',
            'Ref' => '1ec09d88-e1c2-11e3-8c4a-0050568002cf',
            'Number' => '1',
            'CityRef' => '8d5a980d-391c-11dd-90d9-001a92567626',
            'CityDescription' => 'Київ',
            'SettlementRef' => 'e718a680-4b33-11e4-ab6d-005056801329',
            'SettlementDescription' => 'Київ',
            'SettlementAreaDescription' => 'Київська область',
            'Longitude' => '30.542907000000000',
            'Latitude' => '50.354048000000000',
            'PostalCodeUA' => '03045',
            'WarehouseIndex' => '11/1',
            'TotalMaxWeightAllowed' => '0',
            'PlaceMaxWeightAllowed' => '1100',
            'MaxDeclaredCost' => '0',
            'SendingLimitationsOnDimensions' => [
                'Width' => 220,
                'Height' => 220,
                'Length' => 600,
            ],
            'ReceivingLimitationsOnDimensions' => [
                'Width' => 220,
                'Height' => 220,
                'Length' => 600,
            ],
            'WarehouseStatus' => 'Working',
            'DenyToSelect' => '0',
        ], $data);
    }
}
