<?php

/**
 * Description of GetCounterpartiesRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Counterparty;

use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class GetCounterpartiesRequestTest extends TestCase
{
    public function testGetSenderCounterpartiesExpectsSenderPropertyAndCounterparties(): void
    {
        NovaPoshtaResponseMocker::mockGetSenderCounterparties();

        $response = $this->buildConnector()->getSenderCounterparties();

        $this->assertSame('Counterparty', $this->getLastSentBody()['modelName']);
        $this->assertSame('getCounterparties', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'CounterpartyProperty' => 'Sender',
            'Page' => 1,
        ], $this->getLastSentMethodProperties());

        $counterparty = $response->getCounterparties()[0];
        $this->assertSame('0a8e3c6b-1f3d-11ea-8513-b88303659df5', $counterparty->getRef());
        $this->assertSame('ФОП Іваненко Іван Іванович', $counterparty->getDescription());
        $this->assertSame('8d5a980d-391c-11dd-90d9-001a92567626', $counterparty->getCityRef());
    }
}
