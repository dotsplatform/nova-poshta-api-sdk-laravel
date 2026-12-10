<?php

/**
 * Description of DeletedScanSheetsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Responses\ScanSheet;

use Dots\NovaPoshta\Client\Responses\ScanSheet\DeletedScanSheetsDTO;
use Tests\TestCase;

class DeletedScanSheetsDTOTest extends TestCase
{
    public function testFromEnvelopeExpectsDeletedRefsFromScanSheetRefsObject(): void
    {
        $deletedScanSheets = DeletedScanSheetsDTO::fromEnvelope($this->makeEnvelope([
            'success' => true,
            'data' => [
                'ScanSheetRefs' => [
                    'Errors' => [],
                    'Success' => [
                        ['Ref' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db', 'Number' => '105-83106340'],
                    ],
                ],
            ],
            'warningCodes' => [],
        ]));

        $this->assertSame(['8f2a1c4e-d6b3-11ee-a60f-48df37b921db'], $deletedScanSheets->getDeletedRefs());
        $this->assertSame([], $deletedScanSheets->getAlreadyDeletedRefs());
        $this->assertSame([], $deletedScanSheets->getErrors());
    }

    public function testFromEnvelopeExpectsRepeatedDeleteReportedAsAlreadyDeleted(): void
    {
        $deletedScanSheets = DeletedScanSheetsDTO::fromEnvelope($this->makeEnvelope([
            'success' => true,
            'data' => [
                'ScanSheetRefs' => [
                    'Errors' => [
                        [
                            'Ref' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
                            'Error' => 'Реєстр видалено',
                            'Number' => '105-83106340',
                        ],
                    ],
                    'Success' => [],
                ],
            ],
            'warningCodes' => ['30001302603'],
        ]));

        $this->assertSame([], $deletedScanSheets->getDeletedRefs());
        $this->assertSame(['8f2a1c4e-d6b3-11ee-a60f-48df37b921db'], $deletedScanSheets->getAlreadyDeletedRefs());
        $this->assertSame([], $deletedScanSheets->getErrors());
    }

    public function testFromEnvelopeExpectsErrorsWithoutAlreadyDeletedWarning(): void
    {
        $deletedScanSheets = DeletedScanSheetsDTO::fromEnvelope($this->makeEnvelope([
            'success' => true,
            'data' => [
                'ScanSheetRefs' => [
                    'Errors' => [
                        [
                            'Ref' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
                            'Error' => 'ScanSheet is closed',
                            'Number' => '105-83106340',
                        ],
                    ],
                    'Success' => [],
                ],
            ],
        ]));

        $this->assertSame([], $deletedScanSheets->getDeletedRefs());
        $this->assertSame([], $deletedScanSheets->getAlreadyDeletedRefs());
        $this->assertSame(['ScanSheet is closed'], $deletedScanSheets->getErrors());
    }
}
