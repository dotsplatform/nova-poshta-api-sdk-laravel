<?php

/**
 * Description of SettlementResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class SettlementResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Present' => 'м. Київ, Київська обл.',
            'Warehouses' => 5542,
            'MainDescription' => 'Київ',
            'Area' => 'Київська',
            'Region' => '',
            'SettlementTypeCode' => 'м.',
            'Ref' => 'e718a680-4b33-11e4-ab6d-005056801329',
            'DeliveryCity' => '8d5a980d-391c-11dd-90d9-001a92567626',
            'AddressDeliveryAllowed' => true,
            'StreetsAvailability' => true,
            'ParentRegionTypes' => 'область',
            'ParentRegionCode' => 'обл.',
            'RegionTypes' => '',
            'RegionTypesCode' => '',
        ], $data);
    }
}
