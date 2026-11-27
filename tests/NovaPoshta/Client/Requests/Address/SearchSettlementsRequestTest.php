<?php

/**
 * Description of SearchSettlementsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementsDTO;
use Dots\NovaPoshta\Mock\Data\SettlementResponseGenerator;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class SearchSettlementsRequestTest extends TestCase
{
    public function testSearchSettlementsExpectsMethodProperties(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlements();

        $this->buildConnector()->searchSettlements(SearchSettlementsDTO::fromArray([
            'cityName' => 'київ',
            'page' => 2,
            'limit' => 20,
        ]));

        $this->assertSame('Address', $this->getLastSentBody()['modelName']);
        $this->assertSame('searchSettlements', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'CityName' => 'київ',
            'Page' => 2,
            'Limit' => 20,
        ], $this->getLastSentMethodProperties());
    }

    public function testSearchSettlementsExpectsSettlementsWithBothRefs(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlements([
            SettlementResponseGenerator::generate(),
            SettlementResponseGenerator::generate([
                'Present' => 'с. Києво, Хмельницька обл.',
                'Ref' => 'second-settlement-ref',
                'DeliveryCity' => '',
                'Warehouses' => '0',
                'AddressDeliveryAllowed' => false,
                'StreetsAvailability' => false,
            ]),
        ]);

        $response = $this->buildConnector()->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'киє']));

        $this->assertSame(2, $response->getTotalCount());
        $kyiv = $response->getSettlements()[0];
        $this->assertSame('e718a680-4b33-11e4-ab6d-005056801329', $kyiv->getRef());
        $this->assertSame('8d5a980d-391c-11dd-90d9-001a92567626', $kyiv->getDeliveryCityRef());
        $this->assertSame('м. Київ, Київська обл.', $kyiv->getPresent());
        $this->assertSame(5542, $kyiv->getWarehousesCount());
        $this->assertTrue($kyiv->isAddressDeliveryAllowed());
        $this->assertTrue($kyiv->isStreetsAvailable());

        $village = $response->getSettlements()[1];
        $this->assertSame('', $village->getDeliveryCityRef());
        $this->assertSame(0, $village->getWarehousesCount());
        $this->assertFalse($village->isAddressDeliveryAllowed());
    }
}
