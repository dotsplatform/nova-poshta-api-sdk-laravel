<?php

/**
 * Description of InsertScanSheetDocumentsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\ScanSheet;

use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\ScanSheet\DTO\InsertScanSheetDocumentsDTO;
use Dots\NovaPoshta\Client\Requests\ScanSheet\InsertScanSheetDocumentsRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Tests\TestCase;

class InsertScanSheetDocumentsRequestTest extends TestCase
{
    public function testInsertScanSheetDocumentsExpectsNewScanSheetWithoutRef(): void
    {
        NovaPoshtaResponseMocker::mockInsertScanSheetDocuments();

        $this->buildConnector()->insertScanSheetDocuments(InsertScanSheetDocumentsDTO::fromArray([
            'documentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'date' => '10.12.2026',
        ]));

        $this->assertSame('ScanSheet', $this->getLastSentBody()['modelName']);
        $this->assertSame('insertDocuments', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'DocumentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'Date' => '10.12.2026',
        ], $this->getLastSentMethodProperties());
    }

    public function testInsertScanSheetDocumentsExpectsRefWhenAddingToExistingScanSheet(): void
    {
        NovaPoshtaResponseMocker::mockInsertScanSheetDocuments();

        $this->buildConnector()->insertScanSheetDocuments(InsertScanSheetDocumentsDTO::fromArray([
            'documentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'scanSheetRef' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
            'date' => '10.12.2026',
        ]));

        $this->assertSame([
            'DocumentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'Ref' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
        ], $this->getLastSentMethodProperties());
    }

    public function testInsertScanSheetDocumentsExpectsInsertedScanSheet(): void
    {
        NovaPoshtaResponseMocker::mockInsertScanSheetDocuments();

        $insertedScanSheet = $this->buildConnector()->insertScanSheetDocuments($this->makeInsert());

        $this->assertSame('8f2a1c4e-d6b3-11ee-a60f-48df37b921db', $insertedScanSheet->getRef());
        $this->assertSame('105-00012345', $insertedScanSheet->getNumber());
        $this->assertSame('2026-12-10 20:47:33', $insertedScanSheet->getDate());
        $this->assertSame(['5c3e6b7a-cb11-11ee-a60f-48df37b921db'], $insertedScanSheet->getInsertedDocumentRefs());
        $this->assertSame([], $insertedScanSheet->getAlreadyInScanSheetDocumentRefs());
        $this->assertSame([], $insertedScanSheet->getDocumentErrors());
        $this->assertFalse($insertedScanSheet->hasDocumentErrors());
        $this->assertSame('105-00012345', $insertedScanSheet->getRawData()['Number']);
    }

    public function testInsertScanSheetDocumentsExpectsDocumentErrorsFromItemAndNestedData(): void
    {
        NovaPoshtaResponseMocker::mockInsertScanSheetDocuments([
            'Errors' => ['Document 20450123456790 is already in a scan sheet'],
            'Data' => [
                'Errors' => [
                    [
                        'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
                        'Number' => '20450123456789',
                        'Error' => 'Document is not found',
                    ],
                ],
                'Success' => [],
            ],
        ]);

        $insertedScanSheet = $this->buildConnector()->insertScanSheetDocuments($this->makeInsert());

        $this->assertTrue($insertedScanSheet->hasDocumentErrors());
        $this->assertSame([
            'Document 20450123456790 is already in a scan sheet',
            'Document is not found',
        ], $insertedScanSheet->getDocumentErrors());
    }

    public function testInsertScanSheetDocumentsExpectsDocumentAlreadyInScanSheetAsWarningNotError(): void
    {
        NovaPoshtaResponseMocker::mockInsertScanSheetDocuments([
            'Success' => [],
            'Warnings' => ['Date must be empty. Date is change'],
            'Data' => [
                'Errors' => [],
                'Success' => [],
                'Warnings' => [
                    [
                        'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
                        'Number' => '20450123456789',
                        'Warning' => 'Документ уже знаходиться у реєстрі',
                        'ScanSheetNumber' => '105-00012345',
                    ],
                ],
            ],
        ]);

        $insertedScanSheet = $this->buildConnector()->insertScanSheetDocuments($this->makeInsert());

        $this->assertFalse($insertedScanSheet->hasDocumentErrors());
        $this->assertSame([], $insertedScanSheet->getInsertedDocumentRefs());
        $this->assertSame(['5c3e6b7a-cb11-11ee-a60f-48df37b921db'], $insertedScanSheet->getAlreadyInScanSheetDocumentRefs());
        $this->assertCount(1, $insertedScanSheet->getDocumentWarnings());
        $this->assertSame('105-00012345', $insertedScanSheet->getDocumentWarnings()[0]->getScanSheetNumber());
        $this->assertSame('Документ уже знаходиться у реєстрі', $insertedScanSheet->getDocumentWarnings()[0]->getWarning());
    }

    public function testInsertScanSheetDocumentsExpectsExceptionWithNovaPoshtaErrors(): void
    {
        NovaPoshtaResponseMocker::mockError(
            InsertScanSheetDocumentsRequest::class,
            ['20000201204'],
            ['API key expired'],
        );

        $this->expectException(NovaPoshtaApiException::class);

        $this->buildConnector()->insertScanSheetDocuments($this->makeInsert());
    }

    public function testConstructExpectsExceptionForEmptyDocumentRefs(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new InsertScanSheetDocumentsRequest(InsertScanSheetDocumentsDTO::fromArray([
            'documentRefs' => [],
            'date' => '10.12.2026',
        ]));
    }

    private function makeInsert(): InsertScanSheetDocumentsDTO
    {
        return InsertScanSheetDocumentsDTO::fromArray([
            'documentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'date' => '10.12.2026',
        ]);
    }
}
