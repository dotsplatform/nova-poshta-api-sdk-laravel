# Nova Poshta API SDK for Laravel

Thin Saloon connector for the Nova Poshta classic API 2.0 (`https://api.novaposhta.ua/v2.0/json/`).

## Usage

```php
use Dots\NovaPoshta\Client\NovaPoshtaConnectorBuilder;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementsDTO;

$connector = app(NovaPoshtaConnectorBuilder::class)->build($merchantApiKey);

$settlements = $connector->searchSettlements(SearchSettlementsDTO::fromArray([
    'cityName' => 'київ',
]));
```

- The API key belongs to the sender (merchant) counterparty, so the connector is built per key.
  Directory methods (`searchSettlements`, `getWarehouses`, `searchSettlementStreets`, `getWarehouseTypes`,
  `getDocumentPrice`, `getDocumentDeliveryDate`) also work with `build(null)` and return public data.
- `getDocumentPrice` with payment control (`afterpaymentOnGoodsCost`) needs the sender counterparty: pass
  `sender` (counterparty ref) in `GetDocumentPriceDTO`, otherwise Nova Poshta may answer
  20000300442 "Sender not selected". It is sent only when set.
- Nova Poshta answers every call with HTTP 200. A response with `"success": false` throws
  `Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException` with `getErrorCodes()`, `getErrors()`,
  `getWarnings()`. Codes live in `Client\Entities\NovaPoshtaErrorCode`.
- `errors` may be an object keyed by the document ref (`{"<ref>": "Document is register 105-...", "0": "No
  document changed DeletionMark"}`). `getErrors()` lists the texts; `getErrorMessages()` (since 1.2.0) keeps the
  keys; `findErrorMessageStartingWith($prefix)` finds one text. `NovaPoshtaErrorCode::DELETION_REFUSED`
  (`20000201173`) covers both "Document already deleted <n>" and "Document is register <n>" — tell them apart by the
  message. Other codes: `DOCUMENT_PRINTED` (`20000200154`, update of a printed waybill), `SCAN_SHEET_PRINTED`
  (`20000201481`, update of a waybill in a printed register), `POSTOMAT_SINGLE_SEAT_REQUIRED` (`20000200215`),
  `DELETED_DOCUMENT_UPDATE_DENIED` (`20000204044`).
- `getStatusDocuments()` accepts at most 100 documents (`GetStatusDocumentsRequest::MAX_DOCUMENTS_PER_REQUEST`).
- The API has no sandbox. `deleteInternetDocuments()` removes a waybill while it has not been handed over.

## Methods

`NovaPoshtaConnector` (JSON API, `NovaPoshtaConnectorBuilder::build(?string $apiKey)`):

| Group | Method | Nova Poshta call |
|---|---|---|
| Address | `searchSettlements()`, `getWarehouses()`, `searchSettlementStreets()`, `getWarehouseTypes()` | `Address.*` |
| Counterparty | `getSenderCounterparties()`, `getCounterpartyContactPersons()` | `Counterparty.*` |
| InternetDocument | `saveInternetDocument(SaveInternetDocumentDTO)` | `InternetDocument.save` |
| InternetDocument | `updateInternetDocument(UpdateInternetDocumentDTO)` (since 1.2.0) | `InternetDocument.update` |
| InternetDocument | `deleteInternetDocuments(string[] $documentRefs)` | `InternetDocument.delete` |
| InternetDocument | `getDocumentPrice()`, `getDocumentDeliveryDate()` | `InternetDocument.getDocumentPrice` / `getDocumentDeliveryDate` |
| ScanSheet | `insertScanSheetDocuments(InsertScanSheetDocumentsDTO)` (since 1.2.0) | `ScanSheet.insertDocuments` |
| ScanSheet | `removeScanSheetDocuments(string $scanSheetRef, string[] $documentRefs)` (since 1.2.0) | `ScanSheet.removeDocuments` |
| ScanSheet | `deleteScanSheets(string[] $scanSheetRefs)` (since 1.2.0) | `ScanSheet.deleteScanSheet` |
| TrackingDocument | `getStatusDocuments(TrackedDocumentDTO[])` | `TrackingDocument.getStatusDocuments` |

- `updateInternetDocument()` sends `Ref` plus the same property set as `save` (built by
  `InternetDocumentMethodPropertiesBuilder`) and returns `SavedInternetDocumentDTO`.
- `insertScanSheetDocuments()` without `scanSheetRef` creates a new scan sheet (register) dated `date`; with it the
  documents are added to that scan sheet and `Date` is not sent. Rejected documents come back in
  `InsertedScanSheetDTO::getDocumentErrors()` while the call itself succeeds; a document that is already in the scan
  sheet is not an error: `getAlreadyInScanSheetDocumentRefs()` / `getDocumentWarnings()`. Added documents:
  `getInsertedDocumentRefs()`. `getDate()` is `Y-m-d H:i:s` (`NovaPoshtaDateFormat::SCAN_SHEET_DATE_TIME`).
- `removeScanSheetDocuments()` / `deleteScanSheets()` read the object `data` (`DocumentRefs` / `ScanSheetRefs`).
  A repeated scan-sheet delete stays successful: `DeletedScanSheetsDTO::getAlreadyDeletedRefs()`.
- `DocumentStatusDTO` (since 1.2.0) also exposes `getSeatsAmount()`, `getDocumentWeight()`, `getFactualWeight()`,
  `getDateFirstDayStorage()`, `getDatePayedKeeping()`, `getRedeliverySum()` — `null` when Nova Poshta omits them
  or sends an empty string (most details need the sender's phone in `TrackedDocumentDTO`). `SeatsAmount` and
  `FactualWeight` arrive as strings; `ScheduledDeliveryDate` is `d-m-Y H:i:s`
  (`NovaPoshtaDateFormat::TRACKING_DATE_TIME`).

`NovaPoshtaPrintConnector` (print forms on `my.novaposhta.ua`, since 1.2.0,
`NovaPoshtaPrintConnectorBuilder::build(string $apiKey)`):

| Method | Form |
|---|---|
| `printInternetDocuments(string[] $documentNumbers)` | waybill A4 PDF |
| `printMarkings(string[] $documentNumbers, string $form)` | `NovaPoshtaPrintForm::MARKING_85X85` or `MARKING_100X100_ZEBRA` |
| `printScanSheet(string $scanSheetRef)` | scan sheet (register) PDF |

- Every method returns `NovaPoshtaPrintedFileDTO` (`getContents()`, `getContentType()`).
- The key travels in the URL path. Never log the request URL.
- Nova Poshta answers an HTML page with HTTP 200 for a bad key or an unknown document: any response that is not
  `application/pdf` throws `NovaPoshtaApiException` with the error code `NovaPoshtaErrorCode::PRINT_FAILED`
  (`print_failed`).

## Configuration

`config/nova-poshta-api-sdk.php`:

| Key | Env | Default |
|---|---|---|
| `base_url` | `NOVA_POSHTA_API_BASE_URL` | `https://api.novaposhta.ua/v2.0/json/` |
| `print_base_url` | `NOVA_POSHTA_PRINT_BASE_URL` | `https://my.novaposhta.ua` |
| `timeout_seconds` | `NOVA_POSHTA_API_TIMEOUT_SECONDS` | `15` (both connectors) |

## Testing in consumers

`Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker` adds responses to the global Saloon `MockClient`
(several requests can be mocked in one test). Call `MockClient::destroyGlobal()` in `tearDown()`.

```php
NovaPoshtaResponseMocker::mockSaveInternetDocument(['IntDocNumber' => '20450123456789']);
NovaPoshtaResponseMocker::mockError(SaveInternetDocumentRequest::class, ['20000900746'], ['Phone is invalid']);
NovaPoshtaResponseMocker::mockUpdateInternetDocument();
NovaPoshtaResponseMocker::mockInsertScanSheetDocuments(['Number' => '105-00012345']);
NovaPoshtaResponseMocker::mockRemoveScanSheetDocuments([$documentRef]);
NovaPoshtaResponseMocker::mockDeleteScanSheets([$scanSheetRef]);
NovaPoshtaResponseMocker::mockDeleteAlreadyDeletedScanSheets([$scanSheetRef]);
NovaPoshtaResponseMocker::mockError(DeleteInternetDocumentRequest::class, ['20000201173'], [$documentRef => 'Document is register 105-...']);
NovaPoshtaResponseMocker::mockPrintInternetDocuments(); // also mockPrintMarkings(), mockPrintScanSheet()
NovaPoshtaResponseMocker::mockPrintFailure(PrintInternetDocumentsRequest::class); // HTML page -> print_failed
```

## Development

```bash
composer install
composer init-pre-commit
vendor/bin/phpunit
vendor/bin/phpstan analyse --memory-limit=2G
```
