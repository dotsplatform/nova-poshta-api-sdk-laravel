<?php

/**
 * Description of InsertedScanSheetDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\ScanSheet;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class InsertedScanSheetDTO extends DTO
{
    protected string $ref;

    protected string $number;

    protected string $date;

    /** @var string[] */
    protected array $insertedDocumentRefs;

    /** @var string[] */
    protected array $documentErrors;

    /** @var ScanSheetDocumentWarningDTO[] */
    protected array $documentWarnings;

    protected array $rawData;

    /**
     * data[0] = {Ref, Number, Date ("Y-m-d H:i:s"), Errors, Success: [{Ref, Number}], Warnings,
     * Data: {Errors, Success, Warnings}}. A document that is already in the scan sheet is not an error: it comes
     * back with an empty "Success" and a warning in "Data" -> "Warnings" ({Ref, Number, Warning, ScanSheetNumber}).
     */
    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $scanSheetItem = $envelope->getFirstItem();
        $nestedData = NovaPoshtaDataItem::fromArray($scanSheetItem->getArray('Data'));

        return static::fromArray([
            'ref' => $scanSheetItem->getString('Ref'),
            'number' => $scanSheetItem->getString('Number'),
            'date' => $scanSheetItem->getString('Date'),
            'insertedDocumentRefs' => self::collectInsertedDocumentRefs($scanSheetItem, $nestedData),
            'documentErrors' => self::collectDocumentErrors($scanSheetItem, $nestedData),
            'documentWarnings' => self::collectDocumentWarnings($scanSheetItem, $nestedData),
            'rawData' => $envelope->getDataItems()[0] ?? [],
        ]);
    }

    /**
     * @return string[]
     */
    private static function collectInsertedDocumentRefs(
        NovaPoshtaDataItem $scanSheetItem,
        NovaPoshtaDataItem $nestedData,
    ): array {
        $successItems = array_merge($scanSheetItem->getItems('Success'), $nestedData->getItems('Success'));

        $insertedDocumentRefs = [];
        foreach ($successItems as $successItem) {
            $documentRef = $successItem->findString('Ref');
            if ($documentRef === null) {
                continue;
            }

            if (in_array($documentRef, $insertedDocumentRefs, true)) {
                continue;
            }

            $insertedDocumentRefs[] = $documentRef;
        }

        return $insertedDocumentRefs;
    }

    /**
     * Rejected documents are listed either in "Errors" of the item itself or
     * in "Data" -> "Errors", while the envelope stays successful.
     *
     * @return string[]
     */
    private static function collectDocumentErrors(NovaPoshtaDataItem $scanSheetItem, NovaPoshtaDataItem $nestedData): array
    {
        return array_merge(
            $scanSheetItem->getMessages('Errors'),
            $nestedData->getMessages('Errors'),
        );
    }

    /**
     * Plain-text warnings (e.g. "Date must be empty. Date is change") carry no document and are skipped.
     *
     * @return ScanSheetDocumentWarningDTO[]
     */
    private static function collectDocumentWarnings(NovaPoshtaDataItem $scanSheetItem, NovaPoshtaDataItem $nestedData): array
    {
        $warningItems = array_merge($scanSheetItem->getItems('Warnings'), $nestedData->getItems('Warnings'));

        $documentWarnings = [];
        foreach ($warningItems as $warningItem) {
            if ($warningItem->findString('Ref') === null) {
                continue;
            }

            $documentWarnings[] = ScanSheetDocumentWarningDTO::fromDataItem($warningItem);
        }

        return $documentWarnings;
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    /**
     * Nova Poshta format: NovaPoshtaDateFormat::SCAN_SHEET_DATE_TIME.
     */
    public function getDate(): string
    {
        return $this->date;
    }

    /**
     * @return string[]
     */
    public function getInsertedDocumentRefs(): array
    {
        return $this->insertedDocumentRefs;
    }

    /**
     * @return string[]
     */
    public function getDocumentErrors(): array
    {
        return $this->documentErrors;
    }

    public function hasDocumentErrors(): bool
    {
        return ! empty($this->documentErrors);
    }

    /**
     * @return ScanSheetDocumentWarningDTO[]
     */
    public function getDocumentWarnings(): array
    {
        return $this->documentWarnings;
    }

    /**
     * @return string[]
     */
    public function getAlreadyInScanSheetDocumentRefs(): array
    {
        $documentRefs = [];
        foreach ($this->documentWarnings as $documentWarning) {
            if (! $documentWarning->isAlreadyInScanSheet()) {
                continue;
            }

            $documentRefs[] = $documentWarning->getDocumentRef();
        }

        return $documentRefs;
    }

    public function getRawData(): array
    {
        return $this->rawData;
    }
}
