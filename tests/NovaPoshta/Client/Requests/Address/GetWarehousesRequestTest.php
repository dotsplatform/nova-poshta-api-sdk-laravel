<?php

/**
 * Description of GetWarehousesRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Requests\Address\DTO\GetWarehousesDTO;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class GetWarehousesRequestTest extends TestCase
{
    public function testGetWarehousesExpectsOnlyFilledFiltersInMethodProperties(): void
    {
        NovaPoshtaResponseMocker::mockGetWarehouses();

        $this->buildConnector()->getWarehouses(GetWarehousesDTO::fromArray([
            'settlementRef' => 'e718a680-4b33-11e4-ab6d-005056801329',
            'findByString' => '1001',
        ]));

        $this->assertSame('Address', $this->getLastSentBody()['modelName']);
        $this->assertSame('getWarehouses', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'SettlementRef' => 'e718a680-4b33-11e4-ab6d-005056801329',
            'FindByString' => '1001',
            'Page' => 1,
            'Limit' => 500,
        ], $this->getLastSentMethodProperties());
    }

    public function testGetWarehousesExpectsBranchAndPostomatWithLimits(): void
    {
        NovaPoshtaResponseMocker::mockGetWarehouses();

        $response = $this->buildConnector()->getWarehouses(GetWarehousesDTO::fromArray([
            'cityRef' => '8d5a980d-391c-11dd-90d9-001a92567626',
        ]));

        $this->assertSame(2, $response->getTotalCount());

        $branch = $response->getWarehouses()[0];
        $this->assertSame('Branch', $branch->getCategoryOfWarehouse());
        $this->assertSame('1', $branch->getNumber());
        $this->assertNull($branch->getTotalMaxWeightAllowedKg());
        $this->assertSame(1100.0, $branch->getPlaceMaxWeightAllowedKg());
        $this->assertNull($branch->getMaxDeclaredCost());
        $this->assertSame(50.354048, $branch->getLatitude());
        $this->assertSame('Working', $branch->getWarehouseStatus());
        $this->assertFalse($branch->isDenyToSelect());

        $postomat = $response->getWarehouses()[1];
        $this->assertSame('Postomat', $postomat->getCategoryOfWarehouse());
        $this->assertSame('f9316480-5f2d-425d-bc2c-ac7cd29decf0', $postomat->getTypeOfWarehouseRef());
        $this->assertSame(20.0, $postomat->getTotalMaxWeightAllowedKg());
        $this->assertSame(29000.0, $postomat->getMaxDeclaredCost());
        $this->assertSame(40.0, $postomat->getReceivingLimitationsOnDimensions()->getWidthCm());
        $this->assertSame(30.0, $postomat->getReceivingLimitationsOnDimensions()->getHeightCm());
        $this->assertSame(60.0, $postomat->getReceivingLimitationsOnDimensions()->getLengthCm());
    }
}
