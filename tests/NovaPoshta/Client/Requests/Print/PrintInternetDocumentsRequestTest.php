<?php

/**
 * Description of PrintInternetDocumentsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Print;

use Dots\NovaPoshta\Client\Requests\Print\PrintInternetDocumentsRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Saloon\Http\Faking\MockClient;
use Tests\TestCase;

class PrintInternetDocumentsRequestTest extends TestCase
{
    public function testPrintInternetDocumentsExpectsGetWithNumbersAndKeyInPath(): void
    {
        NovaPoshtaResponseMocker::mockPrintInternetDocuments();

        $this->buildPrintConnector()->printInternetDocuments(['20450123456789', '20450123456790']);

        $this->assertSame('GET', MockClient::getGlobal()?->getLastPendingRequest()?->getMethod()->value);
        $this->assertSame(
            'https://my.novaposhta.ua/orders/printDocument/orders[]/20450123456789,20450123456790/type/pdf/apiKey/test-nova-poshta-api-key',
            $this->getLastSentUrl(),
        );
    }

    public function testPrintInternetDocumentsExpectsPdfContentsAndContentType(): void
    {
        $pdfContents = NovaPoshtaResponseMocker::mockPrintInternetDocuments();

        $printedFile = $this->buildPrintConnector()->printInternetDocuments(['20450123456789']);

        $this->assertSame($pdfContents, $printedFile->getContents());
        $this->assertStringStartsWith('%PDF-', $printedFile->getContents());
        $this->assertSame('application/pdf', $printedFile->getContentType());
    }

    public function testConstructExpectsExceptionForEmptyDocumentNumbers(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PrintInternetDocumentsRequest([], 'test-nova-poshta-api-key');
    }
}
