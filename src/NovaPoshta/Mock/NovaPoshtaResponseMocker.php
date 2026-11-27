<?php

/**
 * Description of NovaPoshtaResponseMocker.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock;

use Dots\NovaPoshta\Client\Requests\Address\GetWarehousesRequest;
use Dots\NovaPoshta\Client\Requests\Address\GetWarehouseTypesRequest;
use Dots\NovaPoshta\Client\Requests\Address\SearchSettlementsRequest;
use Dots\NovaPoshta\Client\Requests\Address\SearchSettlementStreetsRequest;
use Dots\NovaPoshta\Client\Requests\Counterparty\GetCounterpartiesRequest;
use Dots\NovaPoshta\Client\Requests\Counterparty\GetCounterpartyContactPersonsRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DeleteInternetDocumentRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\GetDocumentDeliveryDateRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\GetDocumentPriceRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\SaveInternetDocumentRequest;
use Dots\NovaPoshta\Client\Requests\TrackingDocument\GetStatusDocumentsRequest;
use Dots\NovaPoshta\Mock\Data\ContactPersonResponseGenerator;
use Dots\NovaPoshta\Mock\Data\CounterpartyResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DocumentDeliveryDateResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DocumentPriceResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DocumentStatusResponseGenerator;
use Dots\NovaPoshta\Mock\Data\ErrorEnvelopeGenerator;
use Dots\NovaPoshta\Mock\Data\PostomatResponseGenerator;
use Dots\NovaPoshta\Mock\Data\SavedInternetDocumentResponseGenerator;
use Dots\NovaPoshta\Mock\Data\SettlementResponseGenerator;
use Dots\NovaPoshta\Mock\Data\SettlementStreetResponseGenerator;
use Dots\NovaPoshta\Mock\Data\SuccessEnvelopeGenerator;
use Dots\NovaPoshta\Mock\Data\WarehouseResponseGenerator;
use Dots\NovaPoshta\Mock\Data\WarehouseTypeResponseGenerator;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

/**
 * Every mock is added to the global Saloon MockClient, so several requests
 * can be mocked in one test. Call MockClient::destroyGlobal() in tearDown.
 */
class NovaPoshtaResponseMocker
{
    private const int HTTP_OK = 200;

    public static function mockSearchSettlements(array $settlements = []): array
    {
        if (empty($settlements)) {
            $settlements = [SettlementResponseGenerator::generate()];
        }

        $envelope = SuccessEnvelopeGenerator::generate([
            [
                'TotalCount' => count($settlements),
                'Addresses' => $settlements,
            ],
        ]);
        self::mock(SearchSettlementsRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetWarehouses(array $warehouses = []): array
    {
        if (empty($warehouses)) {
            $warehouses = [
                WarehouseResponseGenerator::generate(),
                PostomatResponseGenerator::generate(),
            ];
        }

        $envelope = SuccessEnvelopeGenerator::generate($warehouses);
        self::mock(GetWarehousesRequest::class, $envelope);

        return $envelope;
    }

    public static function mockSearchSettlementStreets(array $streets = []): array
    {
        if (empty($streets)) {
            $streets = [SettlementStreetResponseGenerator::generate()];
        }

        $envelope = SuccessEnvelopeGenerator::generate([
            [
                'TotalCount' => count($streets),
                'Addresses' => $streets,
            ],
        ]);
        self::mock(SearchSettlementStreetsRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetWarehouseTypes(array $warehouseTypes = []): array
    {
        if (empty($warehouseTypes)) {
            $warehouseTypes = [WarehouseTypeResponseGenerator::generate()];
        }

        $envelope = SuccessEnvelopeGenerator::generate($warehouseTypes);
        self::mock(GetWarehouseTypesRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetSenderCounterparties(array $counterparties = []): array
    {
        if (empty($counterparties)) {
            $counterparties = [CounterpartyResponseGenerator::generate()];
        }

        $envelope = SuccessEnvelopeGenerator::generate($counterparties);
        self::mock(GetCounterpartiesRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetCounterpartyContactPersons(array $contactPersons = []): array
    {
        if (empty($contactPersons)) {
            $contactPersons = [ContactPersonResponseGenerator::generate()];
        }

        $envelope = SuccessEnvelopeGenerator::generate($contactPersons);
        self::mock(GetCounterpartyContactPersonsRequest::class, $envelope);

        return $envelope;
    }

    public static function mockSaveInternetDocument(array $document = [], array $warningCodes = []): array
    {
        $envelope = SuccessEnvelopeGenerator::generate(
            [SavedInternetDocumentResponseGenerator::generate($document)],
            null,
            $warningCodes,
        );
        self::mock(SaveInternetDocumentRequest::class, $envelope);

        return $envelope;
    }

    /**
     * @param  string[]  $deletedRefs
     */
    public static function mockDeleteInternetDocuments(array $deletedRefs): array
    {
        $deletedItems = [];
        foreach ($deletedRefs as $deletedRef) {
            $deletedItems[] = ['Ref' => $deletedRef];
        }

        $envelope = SuccessEnvelopeGenerator::generate($deletedItems);
        self::mock(DeleteInternetDocumentRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetDocumentPrice(array $price = []): array
    {
        $envelope = SuccessEnvelopeGenerator::generate([DocumentPriceResponseGenerator::generate($price)]);
        self::mock(GetDocumentPriceRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetDocumentDeliveryDate(string $deliveryDate = '2026-11-28 18:00:00.000000'): array
    {
        $envelope = SuccessEnvelopeGenerator::generate([DocumentDeliveryDateResponseGenerator::generate($deliveryDate)]);
        self::mock(GetDocumentDeliveryDateRequest::class, $envelope);

        return $envelope;
    }

    public static function mockGetStatusDocuments(array $documentStatuses = []): array
    {
        if (empty($documentStatuses)) {
            $documentStatuses = [DocumentStatusResponseGenerator::generate()];
        }

        $envelope = SuccessEnvelopeGenerator::generate($documentStatuses);
        self::mock(GetStatusDocumentsRequest::class, $envelope);

        return $envelope;
    }

    /**
     * Nova Poshta reports errors with HTTP 200 and "success": false.
     *
     * @param  class-string  $requestClass
     * @param  string[]  $errorCodes
     * @param  string[]  $errors
     */
    public static function mockError(string $requestClass, array $errorCodes, array $errors): array
    {
        $envelope = ErrorEnvelopeGenerator::generate($errorCodes, $errors);
        self::mock($requestClass, $envelope);

        return $envelope;
    }

    /**
     * @param  class-string  $requestClass
     */
    private static function mock(string $requestClass, array $envelope): void
    {
        $mockResponse = MockResponse::make($envelope, self::HTTP_OK);

        $globalMockClient = MockClient::getGlobal();
        if ($globalMockClient === null) {
            MockClient::global([$requestClass => $mockResponse]);

            return;
        }

        $globalMockClient->addResponses([$requestClass => $mockResponse]);
    }
}
