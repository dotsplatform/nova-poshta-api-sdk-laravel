<?php

/**
 * Description of GetDocumentPriceRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\GetDocumentPriceDTO;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class GetDocumentPriceRequestTest extends TestCase
{
    public function testGetDocumentPriceExpectsMethodPropertiesAndPrice(): void
    {
        NovaPoshtaResponseMocker::mockGetDocumentPrice(['CostAfterpaymentOnGoodsCost' => 25]);

        $price = $this->buildConnector()->getDocumentPrice(GetDocumentPriceDTO::fromArray([
            'citySender' => 'sender-city-ref',
            'cityRecipient' => 'recipient-city-ref',
            'serviceType' => 'WarehouseWarehouse',
            'cargoType' => 'Parcel',
            'weightKg' => 1,
            'cost' => 500,
        ]));

        $this->assertSame('getDocumentPrice', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'CitySender' => 'sender-city-ref',
            'CityRecipient' => 'recipient-city-ref',
            'ServiceType' => 'WarehouseWarehouse',
            'CargoType' => 'Parcel',
            'Weight' => 1,
            'Cost' => 500,
            'SeatsAmount' => 1,
        ], $this->getLastSentMethodProperties());

        $this->assertSame(90.0, $price->getCost());
        $this->assertSame(500.0, $price->getAssessedCost());
        $this->assertSame(30.0, $price->getCostRedelivery());
        $this->assertSame(25.0, $price->getCostAfterpaymentOnGoodsCost());
        $this->assertNull($price->getCostPack());
    }

    public function testGetDocumentPriceWithSenderExpectsSenderInMethodProperties(): void
    {
        NovaPoshtaResponseMocker::mockGetDocumentPrice();

        $this->buildConnector()->getDocumentPrice(GetDocumentPriceDTO::fromArray([
            'sender' => 'sender-counterparty-ref',
            'citySender' => 'sender-city-ref',
            'cityRecipient' => 'recipient-city-ref',
            'serviceType' => 'WarehouseWarehouse',
            'cargoType' => 'Parcel',
            'weightKg' => 1,
            'cost' => 500,
            'afterpaymentOnGoodsCost' => 500,
        ]));

        $this->assertSame([
            'Sender' => 'sender-counterparty-ref',
            'CitySender' => 'sender-city-ref',
            'CityRecipient' => 'recipient-city-ref',
            'ServiceType' => 'WarehouseWarehouse',
            'CargoType' => 'Parcel',
            'Weight' => 1,
            'Cost' => 500,
            'SeatsAmount' => 1,
            'AfterpaymentOnGoodsCost' => 500,
        ], $this->getLastSentMethodProperties());
    }

    public function testGetDocumentPriceWithoutSenderExpectsNoSenderKey(): void
    {
        NovaPoshtaResponseMocker::mockGetDocumentPrice();

        $this->buildConnector()->getDocumentPrice(GetDocumentPriceDTO::fromArray([
            'citySender' => 'sender-city-ref',
            'cityRecipient' => 'recipient-city-ref',
            'serviceType' => 'WarehouseWarehouse',
            'cargoType' => 'Parcel',
            'weightKg' => 1,
            'cost' => 500,
            'afterpaymentOnGoodsCost' => 500,
        ]));

        $this->assertArrayNotHasKey('Sender', $this->getLastSentMethodProperties());
    }
}
