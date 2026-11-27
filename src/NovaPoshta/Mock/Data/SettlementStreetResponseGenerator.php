<?php

/**
 * Description of SettlementStreetResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class SettlementStreetResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'SettlementRef' => 'e718a680-4b33-11e4-ab6d-005056801329',
            'SettlementStreetRef' => 'c2e7f1ab-8ff9-11e5-8f88-005056887b8d',
            'SettlementStreetDescription' => 'Хрещатик',
            'Present' => 'вул. Хрещатик',
            'StreetsType' => 'b5a52ff6-7a21-11de-a8a3-001a92567626',
            'StreetsTypeDescription' => 'вул.',
            'Location' => [
                'lat' => 50.4472,
                'lon' => 30.5222,
            ],
        ], $data);
    }
}
