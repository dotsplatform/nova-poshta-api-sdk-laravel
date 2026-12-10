<?php

/**
 * Description of NovaPoshtaPrintConnectorTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client;

use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\Print\PrintInternetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\Print\PrintScanSheetRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Tests\TestCase;

class NovaPoshtaPrintConnectorTest extends TestCase
{
    public function testSendExpectsPrintFailedWhenNovaPoshtaAnswersHtmlPage(): void
    {
        NovaPoshtaResponseMocker::mockPrintFailure(PrintInternetDocumentsRequest::class);

        try {
            $this->buildPrintConnector()->printInternetDocuments(['20450123456789']);
            $this->fail('NovaPoshtaApiException was expected');
        } catch (NovaPoshtaApiException $exception) {
            $this->assertSame(['print_failed'], $exception->getErrorCodes());
            $this->assertTrue($exception->hasErrorCode('print_failed'));
            $this->assertSame(200, $exception->getCode());
            $this->assertStringContainsString('text/html', $exception->getMessage());
        }
    }

    public function testSendExpectsPrintFailedWhenNovaPoshtaAnswersServerError(): void
    {
        MockClient::global([
            PrintScanSheetRequest::class => MockResponse::make('<html>Bad Gateway</html>', 502, [
                'Content-Type' => 'text/html',
            ]),
        ]);

        try {
            $this->buildPrintConnector()->printScanSheet('8f2a1c4e-d6b3-11ee-a60f-48df37b921db');
            $this->fail('NovaPoshtaApiException was expected');
        } catch (NovaPoshtaApiException $exception) {
            $this->assertSame(['print_failed'], $exception->getErrorCodes());
            $this->assertSame(502, $exception->getCode());
        }
    }

    public function testSendExpectsPdfWithCharsetToBeAccepted(): void
    {
        MockClient::global([
            PrintInternetDocumentsRequest::class => MockResponse::make('%PDF-1.4', 200, [
                'Content-Type' => 'Application/PDF; charset=binary',
            ]),
        ]);

        $printedFile = $this->buildPrintConnector()->printInternetDocuments(['20450123456789']);

        $this->assertSame('%PDF-1.4', $printedFile->getContents());
    }
}
