<?php

/**
 * Description of RemoveScanSheetDocumentsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\ScanSheet;

use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\ScanSheet\RemoveScanSheetDocumentsRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Tests\TestCase;

class RemoveScanSheetDocumentsRequestTest extends TestCase
{
    public function testRemoveScanSheetDocumentsExpectsDocumentRefsAndScanSheetRef(): void
    {
        NovaPoshtaResponseMocker::mockRemoveScanSheetDocuments(['5c3e6b7a-cb11-11ee-a60f-48df37b921db']);

        $this->buildConnector()->removeScanSheetDocuments(
            '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
            ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
        );

        $this->assertSame('ScanSheet', $this->getLastSentBody()['modelName']);
        $this->assertSame('removeDocuments', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'DocumentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
            'Ref' => '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
        ], $this->getLastSentMethodProperties());
    }

    public function testRemoveScanSheetDocumentsExpectsRemovedDocumentRefs(): void
    {
        NovaPoshtaResponseMocker::mockRemoveScanSheetDocuments(['5c3e6b7a-cb11-11ee-a60f-48df37b921db']);

        $removedDocuments = $this->buildConnector()->removeScanSheetDocuments(
            '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
            ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
        );

        $this->assertSame(['5c3e6b7a-cb11-11ee-a60f-48df37b921db'], $removedDocuments->getRemovedDocumentRefs());
        $this->assertSame([], $removedDocuments->getDocumentErrors());
        $this->assertCount(1, $removedDocuments->getRawData());
    }

    public function testRemoveScanSheetDocumentsExpectsExceptionWithNovaPoshtaErrors(): void
    {
        NovaPoshtaResponseMocker::mockError(
            RemoveScanSheetDocumentsRequest::class,
            ['20000201204'],
            ['API key expired'],
        );

        $this->expectException(NovaPoshtaApiException::class);

        $this->buildConnector()->removeScanSheetDocuments(
            '8f2a1c4e-d6b3-11ee-a60f-48df37b921db',
            ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
        );
    }

    public function testConstructExpectsExceptionForEmptyDocumentRefs(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new RemoveScanSheetDocumentsRequest('8f2a1c4e-d6b3-11ee-a60f-48df37b921db', []);
    }
}
