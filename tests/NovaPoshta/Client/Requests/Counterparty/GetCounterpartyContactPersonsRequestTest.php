<?php

/**
 * Description of GetCounterpartyContactPersonsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Counterparty;

use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class GetCounterpartyContactPersonsRequestTest extends TestCase
{
    public function testGetCounterpartyContactPersonsExpectsCounterpartyRefAndContacts(): void
    {
        NovaPoshtaResponseMocker::mockGetCounterpartyContactPersons();

        $response = $this->buildConnector()->getCounterpartyContactPersons('0a8e3c6b-1f3d-11ea-8513-b88303659df5', 2);

        $this->assertSame('getCounterpartyContactPersons', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'Ref' => '0a8e3c6b-1f3d-11ea-8513-b88303659df5',
            'Page' => 2,
        ], $this->getLastSentMethodProperties());

        $contactPerson = $response->getContactPersons()[0];
        $this->assertSame('3b0e7317-2a6b-11ea-8513-b88303659df5', $contactPerson->getRef());
        $this->assertSame('380671234567', $contactPerson->getPhones());
        $this->assertSame('Іваненко Іван Іванович', $contactPerson->getDescription());
    }
}
