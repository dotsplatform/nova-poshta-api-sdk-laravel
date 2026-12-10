<?php

/**
 * Description of RemovedScanSheetDocumentsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Responses\ScanSheet;

use Dots\NovaPoshta\Client\Responses\ScanSheet\RemovedScanSheetDocumentsDTO;
use Tests\TestCase;

class RemovedScanSheetDocumentsDTOTest extends TestCase
{
    public function testFromEnvelopeExpectsRemovedRefsFromDocumentRefsObject(): void
    {
        $removedDocuments = RemovedScanSheetDocumentsDTO::fromEnvelope($this->makeEnvelope([
            'success' => true,
            'data' => [
                'DocumentRefs' => [
                    'Errors' => [],
                    'Success' => [
                        [
                            'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
                            'Number' => '20450123456789',
                            'Document' => '20450123456789',
                        ],
                    ],
                ],
            ],
            'errors' => [],
            'errorCodes' => [],
        ]));

        $this->assertSame(['5c3e6b7a-cb11-11ee-a60f-48df37b921db'], $removedDocuments->getRemovedDocumentRefs());
        $this->assertSame([], $removedDocuments->getDocumentErrors());
        $this->assertArrayHasKey('DocumentRefs', $removedDocuments->getRawData());
    }

    public function testFromEnvelopeExpectsDocumentErrors(): void
    {
        $removedDocuments = RemovedScanSheetDocumentsDTO::fromEnvelope($this->makeEnvelope([
            'success' => true,
            'data' => [
                'DocumentRefs' => [
                    'Errors' => [
                        [
                            'Ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
                            'Number' => '20450123456789',
                            'Error' => 'Document is not in the scan sheet',
                        ],
                    ],
                    'Success' => [],
                ],
            ],
        ]));

        $this->assertSame([], $removedDocuments->getRemovedDocumentRefs());
        $this->assertSame(['Document is not in the scan sheet'], $removedDocuments->getDocumentErrors());
    }
}
