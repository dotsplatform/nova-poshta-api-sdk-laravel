<?php

/**
 * Description of DeleteScanSheetsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\ScanSheet;

use Dots\NovaPoshta\Client\Requests\ScanSheet\DeleteScanSheetsRequest;
use Dots\NovaPoshta\Mock\Data\DeletedScanSheetResponseGenerator;
use Dots\NovaPoshta\Mock\Data\SuccessEnvelopeGenerator;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Tests\TestCase;

class DeleteScanSheetsRequestTest extends TestCase
{
    public function testDeleteScanSheetsExpectsScanSheetRefsAndDeletedRefs(): void
    {
        NovaPoshtaResponseMocker::mockDeleteScanSheets(['8f2a1c4e-d6b3-11ee-a60f-48df37b921db']);

        $deletedScanSheets = $this->buildConnector()->deleteScanSheets(['8f2a1c4e-d6b3-11ee-a60f-48df37b921db']);

        $this->assertSame('ScanSheet', $this->getLastSentBody()['modelName']);
        $this->assertSame('deleteScanSheet', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'ScanSheetRefs' => ['8f2a1c4e-d6b3-11ee-a60f-48df37b921db'],
        ], $this->getLastSentMethodProperties());
        $this->assertSame(['8f2a1c4e-d6b3-11ee-a60f-48df37b921db'], $deletedScanSheets->getDeletedRefs());
        $this->assertSame([], $deletedScanSheets->getErrors());
    }

    public function testDeleteScanSheetsExpectsRepeatedDeleteAsAlreadyDeleted(): void
    {
        NovaPoshtaResponseMocker::mockDeleteAlreadyDeletedScanSheets(['9a1b2c3d-d6b3-11ee-a60f-48df37b921db']);

        $deletedScanSheets = $this->buildConnector()->deleteScanSheets(['9a1b2c3d-d6b3-11ee-a60f-48df37b921db']);

        $this->assertSame([], $deletedScanSheets->getDeletedRefs());
        $this->assertSame(['9a1b2c3d-d6b3-11ee-a60f-48df37b921db'], $deletedScanSheets->getAlreadyDeletedRefs());
        $this->assertSame([], $deletedScanSheets->getErrors());
    }

    public function testDeleteScanSheetsExpectsItemErrorsNotCountedAsDeleted(): void
    {
        MockClient::global([
            DeleteScanSheetsRequest::class => MockResponse::make(SuccessEnvelopeGenerator::generate(
                DeletedScanSheetResponseGenerator::generate([], [
                    [
                        'Ref' => '9a1b2c3d-d6b3-11ee-a60f-48df37b921db',
                        'Error' => 'ScanSheet is closed',
                        'Number' => '105-00012345',
                    ],
                ]),
            )),
        ]);

        $deletedScanSheets = $this->buildConnector()->deleteScanSheets(['9a1b2c3d-d6b3-11ee-a60f-48df37b921db']);

        $this->assertSame([], $deletedScanSheets->getDeletedRefs());
        $this->assertSame(['ScanSheet is closed'], $deletedScanSheets->getErrors());
    }

    public function testConstructExpectsExceptionForEmptyRefs(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DeleteScanSheetsRequest([]);
    }
}
