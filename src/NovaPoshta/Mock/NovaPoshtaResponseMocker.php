<?php

/**
 * Description of NovaPoshtaResponseMocker.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaWarningCode;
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
use Dots\NovaPoshta\Client\Requests\InternetDocument\UpdateInternetDocumentRequest;
use Dots\NovaPoshta\Client\Requests\Print\PrintInternetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\Print\PrintMarkingsRequest;
use Dots\NovaPoshta\Client\Requests\Print\PrintScanSheetRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\DeleteScanSheetsRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\InsertScanSheetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\RemoveScanSheetDocumentsRequest;
use Dots\NovaPoshta\Client\Requests\TrackingDocument\GetStatusDocumentsRequest;
use Dots\NovaPoshta\Mock\Data\ContactPersonResponseGenerator;
use Dots\NovaPoshta\Mock\Data\CounterpartyResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DeletedScanSheetResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DocumentDeliveryDateResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DocumentPriceResponseGenerator;
use Dots\NovaPoshta\Mock\Data\DocumentStatusResponseGenerator;
use Dots\NovaPoshta\Mock\Data\ErrorEnvelopeGenerator;
use Dots\NovaPoshta\Mock\Data\InsertedScanSheetResponseGenerator;
use Dots\NovaPoshta\Mock\Data\PostomatResponseGenerator;
use Dots\NovaPoshta\Mock\Data\PrintedPdfGenerator;
use Dots\NovaPoshta\Mock\Data\PrintErrorPageGenerator;
use Dots\NovaPoshta\Mock\Data\RemovedScanSheetDocumentsResponseGenerator;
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

    private const string PDF_CONTENT_TYPE = 'application/pdf';

    private const string HTML_CONTENT_TYPE = 'text/html; charset=UTF-8';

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

    public static function mockUpdateInternetDocument(array $document = [], array $warningCodes = []): array
    {
        $envelope = SuccessEnvelopeGenerator::generate(
            [SavedInternetDocumentResponseGenerator::generate($document)],
            null,
            $warningCodes,
        );
        self::mock(UpdateInternetDocumentRequest::class, $envelope);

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

    public static function mockInsertScanSheetDocuments(array $scanSheet = []): array
    {
        $envelope = SuccessEnvelopeGenerator::generate([InsertedScanSheetResponseGenerator::generate($scanSheet)]);
        self::mock(InsertScanSheetDocumentsRequest::class, $envelope);

        return $envelope;
    }

    /**
     * @param  string[]  $removedDocumentRefs
     */
    public static function mockRemoveScanSheetDocuments(array $removedDocumentRefs): array
    {
        $envelope = SuccessEnvelopeGenerator::generate(
            RemovedScanSheetDocumentsResponseGenerator::generate($removedDocumentRefs),
        );
        self::mock(RemoveScanSheetDocumentsRequest::class, $envelope);

        return $envelope;
    }

    /**
     * @param  string[]  $deletedScanSheetRefs
     */
    public static function mockDeleteScanSheets(array $deletedScanSheetRefs): array
    {
        $envelope = SuccessEnvelopeGenerator::generate(
            DeletedScanSheetResponseGenerator::generate($deletedScanSheetRefs),
        );
        self::mock(DeleteScanSheetsRequest::class, $envelope);

        return $envelope;
    }

    /**
     * A repeated ScanSheet.deleteScanSheet: still "success": true, the scan sheet in "Errors" ("Реєстр видалено").
     *
     * @param  string[]  $alreadyDeletedScanSheetRefs
     */
    public static function mockDeleteAlreadyDeletedScanSheets(array $alreadyDeletedScanSheetRefs): array
    {
        $envelope = SuccessEnvelopeGenerator::generate(
            DeletedScanSheetResponseGenerator::generateAlreadyDeleted($alreadyDeletedScanSheetRefs),
            null,
            [NovaPoshtaWarningCode::SCAN_SHEET_ALREADY_DELETED],
        );
        self::mock(DeleteScanSheetsRequest::class, $envelope);

        return $envelope;
    }

    public static function mockPrintInternetDocuments(?string $pdfContents = null): string
    {
        $pdfContents ??= PrintedPdfGenerator::generate();
        self::mockFile(PrintInternetDocumentsRequest::class, $pdfContents, self::PDF_CONTENT_TYPE);

        return $pdfContents;
    }

    public static function mockPrintMarkings(?string $pdfContents = null): string
    {
        $pdfContents ??= PrintedPdfGenerator::generate();
        self::mockFile(PrintMarkingsRequest::class, $pdfContents, self::PDF_CONTENT_TYPE);

        return $pdfContents;
    }

    public static function mockPrintScanSheet(?string $pdfContents = null): string
    {
        $pdfContents ??= PrintedPdfGenerator::generate();
        self::mockFile(PrintScanSheetRequest::class, $pdfContents, self::PDF_CONTENT_TYPE);

        return $pdfContents;
    }

    /**
     * my.novaposhta.ua answers an HTML page with HTTP 200 for a bad key or an unknown document.
     *
     * @param  class-string  $printRequestClass
     */
    public static function mockPrintFailure(string $printRequestClass): string
    {
        $errorPage = PrintErrorPageGenerator::generate();
        self::mockFile($printRequestClass, $errorPage, self::HTML_CONTENT_TYPE);

        return $errorPage;
    }

    /**
     * Nova Poshta reports errors with HTTP 200 and "success": false.
     *
     * $errors may be keyed by the document ref, as Nova Poshta sends them for InternetDocument.delete:
     * ['<ref>' => 'Document is register 105-...', '0' => 'No document changed DeletionMark'].
     *
     * @param  class-string  $requestClass
     * @param  string[]  $errorCodes
     * @param  array<int|string, string>  $errors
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
        self::addToGlobalMockClient($requestClass, MockResponse::make($envelope, self::HTTP_OK));
    }

    /**
     * @param  class-string  $requestClass
     */
    private static function mockFile(string $requestClass, string $contents, string $contentType): void
    {
        $mockResponse = MockResponse::make($contents, self::HTTP_OK, [
            'Content-Type' => $contentType,
        ]);
        self::addToGlobalMockClient($requestClass, $mockResponse);
    }

    /**
     * @param  class-string  $requestClass
     */
    private static function addToGlobalMockClient(string $requestClass, MockResponse $mockResponse): void
    {
        $globalMockClient = MockClient::getGlobal();
        if ($globalMockClient === null) {
            MockClient::global([$requestClass => $mockResponse]);

            return;
        }

        $globalMockClient->addResponses([$requestClass => $mockResponse]);
    }
}
