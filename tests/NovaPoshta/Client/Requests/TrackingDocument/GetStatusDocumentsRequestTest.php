<?php

/**
 * Description of GetStatusDocumentsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\TrackingDocument;

use Dots\NovaPoshta\Client\Requests\TrackingDocument\DTO\TrackedDocumentDTO;
use Dots\NovaPoshta\Client\Requests\TrackingDocument\GetStatusDocumentsRequest;
use Dots\NovaPoshta\Mock\Data\DocumentStatusResponseGenerator;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Tests\TestCase;

class GetStatusDocumentsRequestTest extends TestCase
{
    public function testGetStatusDocumentsExpectsDocumentsWithOptionalPhone(): void
    {
        NovaPoshtaResponseMocker::mockGetStatusDocuments();

        $this->buildConnector()->getStatusDocuments([
            TrackedDocumentDTO::fromArray(['documentNumber' => '20450123456789', 'phone' => '380501234567']),
            TrackedDocumentDTO::fromArray(['documentNumber' => '20450123456790']),
        ]);

        $this->assertSame('TrackingDocument', $this->getLastSentBody()['modelName']);
        $this->assertSame('getStatusDocuments', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'Documents' => [
                ['DocumentNumber' => '20450123456789', 'Phone' => '380501234567'],
                ['DocumentNumber' => '20450123456790'],
            ],
        ], $this->getLastSentMethodProperties());
    }

    public function testGetStatusDocumentsExpectsParsedStatuses(): void
    {
        NovaPoshtaResponseMocker::mockGetStatusDocuments([
            DocumentStatusResponseGenerator::generate(),
            DocumentStatusResponseGenerator::generate([
                'Number' => '20450123456790',
                'StatusCode' => '9',
                'Status' => 'Відправлення отримано',
                'AmountPaid' => '1250.50',
            ]),
        ]);

        $response = $this->buildConnector()->getStatusDocuments([
            TrackedDocumentDTO::fromArray(['documentNumber' => '20450123456789']),
            TrackedDocumentDTO::fromArray(['documentNumber' => '20450123456790']),
        ]);

        $awaitingPickup = $response->getDocumentStatuses()[0];
        $this->assertSame(7, $awaitingPickup->getStatusCode());
        $this->assertSame('5c3e6b7a-cb11-11ee-a60f-48df37b921db', $awaitingPickup->getDocumentRef());
        $this->assertNull($awaitingPickup->getAmountPaid());

        $received = $response->getDocumentStatuses()[1];
        $this->assertSame('20450123456790', $received->getNumber());
        $this->assertSame(9, $received->getStatusCode());
        $this->assertSame(1250.5, $received->getAmountPaid());
    }

    public function testConstructExpectsExceptionForMoreThanOneHundredDocuments(): void
    {
        $documents = [];
        for ($documentIndex = 0; $documentIndex < 101; $documentIndex++) {
            $documents[] = TrackedDocumentDTO::fromArray(['documentNumber' => (string) (20450000000000 + $documentIndex)]);
        }

        $this->expectException(InvalidArgumentException::class);

        new GetStatusDocumentsRequest($documents);
    }

    public function testConstructExpectsExceptionForEmptyDocuments(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new GetStatusDocumentsRequest([]);
    }
}
