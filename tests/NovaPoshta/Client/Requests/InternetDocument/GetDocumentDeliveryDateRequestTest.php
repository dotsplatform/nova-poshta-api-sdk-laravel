<?php

/**
 * Description of GetDocumentDeliveryDateRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\GetDocumentDeliveryDateDTO;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class GetDocumentDeliveryDateRequestTest extends TestCase
{
    public function testGetDocumentDeliveryDateExpectsMethodPropertiesAndDate(): void
    {
        NovaPoshtaResponseMocker::mockGetDocumentDeliveryDate('2026-11-28 18:00:00.000000');

        $deliveryDate = $this->buildConnector()->getDocumentDeliveryDate(GetDocumentDeliveryDateDTO::fromArray([
            'citySender' => 'sender-city-ref',
            'cityRecipient' => 'recipient-city-ref',
            'serviceType' => 'WarehousePostomat',
            'dateTime' => '27.11.2026',
        ]));

        $this->assertSame('getDocumentDeliveryDate', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'CitySender' => 'sender-city-ref',
            'CityRecipient' => 'recipient-city-ref',
            'ServiceType' => 'WarehousePostomat',
            'DateTime' => '27.11.2026',
        ], $this->getLastSentMethodProperties());

        $this->assertSame('2026-11-28 18:00:00.000000', $deliveryDate->getDeliveryDate());
        $this->assertSame('Europe/Kiev', $deliveryDate->getTimezone());
    }
}
