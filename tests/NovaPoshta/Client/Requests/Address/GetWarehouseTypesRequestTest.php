<?php

/**
 * Description of GetWarehouseTypesRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class GetWarehouseTypesRequestTest extends TestCase
{
    public function testGetWarehouseTypesExpectsEmptyObjectAsMethodProperties(): void
    {
        NovaPoshtaResponseMocker::mockGetWarehouseTypes();

        $response = $this->buildConnector()->getWarehouseTypes();

        $this->assertSame('getWarehouseTypes', $this->getLastSentBody()['calledMethod']);
        $this->assertStringContainsString('"methodProperties":{}', $this->getLastSentEncodedBody());
        $this->assertSame('f9316480-5f2d-425d-bc2c-ac7cd29decf0', $response->getWarehouseTypes()[0]->getRef());
        $this->assertSame('Поштомат', $response->getWarehouseTypes()[0]->getDescription());
    }
}
