<?php

/**
 * Description of NovaPoshtaResponseMockerTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Mock;

use Dots\NovaPoshta\Client\Requests\Address\DTO\GetWarehousesDTO;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementsDTO;
use Dots\NovaPoshta\Client\Requests\ScanSheet\DTO\InsertScanSheetDocumentsDTO;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class NovaPoshtaResponseMockerTest extends TestCase
{
    public function testMocksExpectSeveralRequestsMockedInOneTest(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlements();
        NovaPoshtaResponseMocker::mockGetWarehouses();

        $connector = $this->buildConnector();
        $settlements = $connector->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'київ']));
        $warehouses = $connector->getWarehouses(GetWarehousesDTO::fromArray([
            'settlementRef' => $settlements->getSettlements()[0]->getRef(),
        ]));

        $this->assertCount(1, $settlements->getSettlements());
        $this->assertCount(2, $warehouses->getWarehouses());
    }

    public function testMocksExpectJsonAndPrintRequestsMockedInOneTest(): void
    {
        NovaPoshtaResponseMocker::mockInsertScanSheetDocuments();
        $pdfContents = NovaPoshtaResponseMocker::mockPrintScanSheet();

        $insertedScanSheet = $this->buildConnector()->insertScanSheetDocuments(InsertScanSheetDocumentsDTO::fromArray([
            'documentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'date' => '10.12.2026',
        ]));
        $printedScanSheet = $this->buildPrintConnector()->printScanSheet($insertedScanSheet->getRef());

        $this->assertSame($pdfContents, $printedScanSheet->getContents());
    }
}
