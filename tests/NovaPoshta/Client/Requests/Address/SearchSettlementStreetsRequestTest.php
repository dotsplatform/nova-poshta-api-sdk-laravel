<?php

/**
 * Description of SearchSettlementStreetsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementStreetsDTO;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class SearchSettlementStreetsRequestTest extends TestCase
{
    public function testSearchSettlementStreetsExpectsMethodPropertiesAndStreets(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlementStreets();

        $response = $this->buildConnector()->searchSettlementStreets(SearchSettlementStreetsDTO::fromArray([
            'streetName' => 'Хрещ',
            'settlementRef' => 'e718a680-4b33-11e4-ab6d-005056801329',
        ]));

        $this->assertSame('searchSettlementStreets', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'StreetName' => 'Хрещ',
            'SettlementRef' => 'e718a680-4b33-11e4-ab6d-005056801329',
            'Limit' => 50,
        ], $this->getLastSentMethodProperties());

        $this->assertSame(1, $response->getTotalCount());
        $street = $response->getStreets()[0];
        $this->assertSame('c2e7f1ab-8ff9-11e5-8f88-005056887b8d', $street->getSettlementStreetRef());
        $this->assertSame('Хрещатик', $street->getDescription());
        $this->assertSame('вул. Хрещатик', $street->getPresent());
        $this->assertSame('вул.', $street->getStreetsTypeDescription());
    }
}
