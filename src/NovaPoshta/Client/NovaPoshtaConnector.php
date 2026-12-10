<?php

/**
 * Description of NovaPoshtaConnector.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaCounterpartyProperty;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\Address\DTO\GetWarehousesDTO;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementsDTO;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementStreetsDTO;
use Dots\NovaPoshta\Client\Requests\Address\GetWarehousesRequest;
use Dots\NovaPoshta\Client\Requests\Address\GetWarehouseTypesRequest;
use Dots\NovaPoshta\Client\Requests\Address\SearchSettlementsRequest;
use Dots\NovaPoshta\Client\Requests\Address\SearchSettlementStreetsRequest;
use Dots\NovaPoshta\Client\Requests\Counterparty\GetCounterpartiesRequest;
use Dots\NovaPoshta\Client\Requests\Counterparty\GetCounterpartyContactPersonsRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DeleteInternetDocumentRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\GetDocumentDeliveryDateDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\GetDocumentPriceDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\UpdateInternetDocumentDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\GetDocumentDeliveryDateRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\GetDocumentPriceRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\SaveInternetDocumentRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\UpdateInternetDocumentRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\DeleteScanSheetsRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\DTO\InsertScanSheetDocumentsDTO;
use Dots\NovaPoshta\Client\Requests\ScanSheet\InsertScanSheetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\RemoveScanSheetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\TrackingDocument\DTO\TrackedDocumentDTO;
use Dots\NovaPoshta\Client\Requests\TrackingDocument\GetStatusDocumentsRequest;
use Dots\NovaPoshta\Client\Responses\Address\GetWarehousesResponseDTO;
use Dots\NovaPoshta\Client\Responses\Address\GetWarehouseTypesResponseDTO;
use Dots\NovaPoshta\Client\Responses\Address\SearchSettlementsResponseDTO;
use Dots\NovaPoshta\Client\Responses\Address\SearchSettlementStreetsResponseDTO;
use Dots\NovaPoshta\Client\Responses\Counterparty\GetCounterpartiesResponseDTO;
use Dots\NovaPoshta\Client\Responses\Counterparty\GetCounterpartyContactPersonsResponseDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\DeletedInternetDocumentsDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\DocumentDeliveryDateDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\DocumentPriceDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\SavedInternetDocumentDTO;
use Dots\NovaPoshta\Client\Responses\ScanSheet\DeletedScanSheetsDTO;
use Dots\NovaPoshta\Client\Responses\ScanSheet\InsertedScanSheetDTO;
use Dots\NovaPoshta\Client\Responses\ScanSheet\RemovedScanSheetDocumentsDTO;
use Dots\NovaPoshta\Client\Responses\TrackingDocument\GetStatusDocumentsResponseDTO;
use Saloon\Contracts\Body\HasBody;
use Saloon\Http\Connector;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Plugins\HasTimeout;
use Throwable;

class NovaPoshtaConnector extends Connector implements HasBody
{
    use AlwaysThrowOnErrors;
    use HasJsonBody;
    use HasTimeout;

    public function __construct(
        private readonly ?string $apiKey,
        private readonly string $baseUrl,
        private readonly int $timeoutSeconds,
    ) {
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Directory methods work without a key (public data), every other method
     * is resolved against the counterparty that owns the key.
     */
    protected function defaultBody(): array
    {
        if ($this->apiKey === null) {
            return [];
        }

        return [
            'apiKey' => $this->apiKey,
        ];
    }

    // --- Address ---

    /**
     * @throws NovaPoshtaApiException
     */
    public function searchSettlements(SearchSettlementsDTO $dto): SearchSettlementsResponseDTO
    {
        return $this->send(new SearchSettlementsRequest($dto))->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function getWarehouses(GetWarehousesDTO $dto): GetWarehousesResponseDTO
    {
        return $this->send(new GetWarehousesRequest($dto))->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function searchSettlementStreets(SearchSettlementStreetsDTO $dto): SearchSettlementStreetsResponseDTO
    {
        return $this->send(new SearchSettlementStreetsRequest($dto))->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function getWarehouseTypes(): GetWarehouseTypesResponseDTO
    {
        return $this->send(new GetWarehouseTypesRequest())->dto();
    }

    // --- Counterparty ---

    /**
     * @throws NovaPoshtaApiException
     */
    public function getSenderCounterparties(int $page = 1): GetCounterpartiesResponseDTO
    {
        return $this->send(
            new GetCounterpartiesRequest(NovaPoshtaCounterpartyProperty::SENDER, $page),
        )->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function getCounterpartyContactPersons(
        string $counterpartyRef,
        int $page = 1,
    ): GetCounterpartyContactPersonsResponseDTO {
        return $this->send(new GetCounterpartyContactPersonsRequest($counterpartyRef, $page))->dto();
    }

    // --- InternetDocument ---

    /**
     * @throws NovaPoshtaApiException
     */
    public function saveInternetDocument(SaveInternetDocumentDTO $dto): SavedInternetDocumentDTO
    {
        return $this->send(new SaveInternetDocumentRequest($dto))->dto();
    }

    /**
     * Possible only while the parcel has not been handed over to Nova Poshta.
     *
     * @throws NovaPoshtaApiException
     */
    public function updateInternetDocument(UpdateInternetDocumentDTO $dto): SavedInternetDocumentDTO
    {
        return $this->send(new UpdateInternetDocumentRequest($dto))->dto();
    }

    /**
     * Possible only while the parcel has not been handed over to Nova Poshta.
     *
     * @param  string[]  $documentRefs
     *
     * @throws NovaPoshtaApiException
     */
    public function deleteInternetDocuments(array $documentRefs): DeletedInternetDocumentsDTO
    {
        return $this->send(new DeleteInternetDocumentRequest($documentRefs))->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function getDocumentPrice(GetDocumentPriceDTO $dto): DocumentPriceDTO
    {
        return $this->send(new GetDocumentPriceRequest($dto))->dto();
    }

    /**
     * @throws NovaPoshtaApiException
     */
    public function getDocumentDeliveryDate(GetDocumentDeliveryDateDTO $dto): DocumentDeliveryDateDTO
    {
        return $this->send(new GetDocumentDeliveryDateRequest($dto))->dto();
    }

    // --- ScanSheet ---

    /**
     * Without a scan sheet Ref Nova Poshta creates a new scan sheet.
     *
     * @throws NovaPoshtaApiException
     */
    public function insertScanSheetDocuments(InsertScanSheetDocumentsDTO $dto): InsertedScanSheetDTO
    {
        return $this->send(new InsertScanSheetDocumentsRequest($dto))->dto();
    }

    /**
     * @param  string[]  $documentRefs
     *
     * @throws NovaPoshtaApiException
     */
    public function removeScanSheetDocuments(string $scanSheetRef, array $documentRefs): RemovedScanSheetDocumentsDTO
    {
        return $this->send(new RemoveScanSheetDocumentsRequest($scanSheetRef, $documentRefs))->dto();
    }

    /**
     * @param  string[]  $scanSheetRefs
     *
     * @throws NovaPoshtaApiException
     */
    public function deleteScanSheets(array $scanSheetRefs): DeletedScanSheetsDTO
    {
        return $this->send(new DeleteScanSheetsRequest($scanSheetRefs))->dto();
    }

    // --- TrackingDocument ---

    /**
     * @param  TrackedDocumentDTO[]  $documents  at most GetStatusDocumentsRequest::MAX_DOCUMENTS_PER_REQUEST
     *
     * @throws NovaPoshtaApiException
     */
    public function getStatusDocuments(array $documents): GetStatusDocumentsResponseDTO
    {
        return $this->send(new GetStatusDocumentsRequest($documents))->dto();
    }

    // --- Configuration ---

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

    /**
     * Nova Poshta answers every call with HTTP 200, a failure is signalled
     * only by "success": false in the envelope.
     */
    public function hasRequestFailed(Response $response): ?bool
    {
        if ($response->serverError() || $response->clientError()) {
            return true;
        }

        return ! NovaPoshtaEnvelope::fromResponse($response)->isSuccess();
    }

    public function getRequestException(Response $response, ?Throwable $senderException): ?Throwable
    {
        $envelope = NovaPoshtaEnvelope::fromResponse($response);

        return new NovaPoshtaApiException(
            $envelope,
            $envelope->getErrorMessage(),
            $response->status(),
            $senderException,
        );
    }

    public function hasApiKey(): bool
    {
        return $this->apiKey !== null;
    }
}
