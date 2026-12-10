<?php

/**
 * Description of NovaPoshtaPrintConnector.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaErrorCode;
use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\Print\PrintInternetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\Print\PrintMarkingsRequest;
use Dots\NovaPoshta\Client\Requests\Print\PrintScanSheetRequest;
use Dots\NovaPoshta\Client\Responses\Print\NovaPoshtaPrintedFileDTO;
use Saloon\Http\Connector;
use Saloon\Http\Response;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Plugins\HasTimeout;
use Throwable;

/**
 * Print forms are not part of the JSON API: my.novaposhta.ua answers a PDF,
 * and an HTML page with HTTP 200 for a bad key or an unknown document.
 */
class NovaPoshtaPrintConnector extends Connector
{
    use AlwaysThrowOnErrors;
    use HasTimeout;

    private const string PDF_CONTENT_TYPE = 'application/pdf';

    private const string CONTENT_TYPE_HEADER = 'Content-Type';

    private const string NOT_PDF_ERROR_MESSAGE_TEMPLATE = 'Nova Poshta print returned HTTP %d with content type [%s] instead of a PDF';

    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl,
        private readonly int $timeoutSeconds,
    ) {
    }

    /**
     * @param  string[]  $documentNumbers
     *
     * @throws NovaPoshtaApiException
     */
    public function printInternetDocuments(array $documentNumbers): NovaPoshtaPrintedFileDTO
    {
        return $this->send(new PrintInternetDocumentsRequest($documentNumbers, $this->apiKey))->dto();
    }

    /**
     * @param  string[]  $documentNumbers
     *
     * @throws NovaPoshtaApiException
     */
    public function printMarkings(array $documentNumbers, string $form): NovaPoshtaPrintedFileDTO
    {
        return $this->send(new PrintMarkingsRequest($documentNumbers, $form, $this->apiKey))->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function printScanSheet(string $scanSheetRef): NovaPoshtaPrintedFileDTO
    {
        return $this->send(new PrintScanSheetRequest($scanSheetRef, $this->apiKey))->dto();
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getRequestTimeout(): float
    {
        return $this->timeoutSeconds;
    }

    public function getConnectTimeout(): float
    {
        return $this->timeoutSeconds;
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        if ($response->serverError() || $response->clientError()) {
            return true;
        }

        return ! $this->isPdfResponse($response);
    }

    public function getRequestException(Response $response, ?Throwable $senderException): ?Throwable
    {
        $errorMessage = sprintf(
            self::NOT_PDF_ERROR_MESSAGE_TEMPLATE,
            $response->status(),
            $this->resolveContentType($response),
        );

        return new NovaPoshtaApiException(
            NovaPoshtaEnvelope::fromError(NovaPoshtaErrorCode::PRINT_FAILED, $errorMessage),
            $errorMessage,
            $response->status(),
            $senderException,
        );
    }

    private function isPdfResponse(Response $response): bool
    {
        $contentType = strtolower($this->resolveContentType($response));

        return str_starts_with($contentType, self::PDF_CONTENT_TYPE);
    }

    private function resolveContentType(Response $response): string
    {
        return $response->getPsrResponse()->getHeaderLine(self::CONTENT_TYPE_HEADER);
    }
}
