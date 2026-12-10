<?php

/**
 * Description of DocumentStatusResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class DocumentStatusResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Number' => '20450123456789',
            'StatusCode' => '7',
            'Status' => 'Прибув у відділення',
            'RefEW' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
            'DateCreated' => '27-11-2026 12:00:00',
            'ScheduledDeliveryDate' => '29-11-2026 13:00:00',
            'ActualDeliveryDate' => '2026-11-29 11:42:00',
            'RecipientDateTime' => '',
            'TrackingUpdateDate' => '2026-11-29 11:42:00',
            'WarehouseRecipient' => 'Відділення №1: вул. Пирогівський шлях, 135',
            'WarehouseRecipientRef' => '1ec09d88-e1c2-11e3-8c4a-0050568002cf',
            'CityRecipient' => 'Київ',
            'DocumentCost' => '85',
            'AmountToPay' => '',
            'AmountPaid' => '',
            'AfterpaymentOnGoodsCost' => '',
            'PaymentStatus' => '',
            'UndeliveryReasons' => '',
            'SeatsAmount' => '1',
            'DocumentWeight' => 1.5,
            'FactualWeight' => '1.50',
            'DateFirstDayStorage' => '2026-12-06',
            'DatePayedKeeping' => '2026-12-06 00:00:00',
            'RedeliverySum' => '',
        ], $data);
    }
}
