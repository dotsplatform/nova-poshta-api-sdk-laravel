<?php

/**
 * Description of DeletedScanSheetsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\ScanSheet;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaWarningCode;

class DeletedScanSheetsDTO extends DTO
{
    private const string RESULT_KEY = 'ScanSheetRefs';

    /** @var string[] */
    protected array $deletedRefs;

    /** @var string[] */
    protected array $alreadyDeletedRefs;

    /** @var string[] */
    protected array $errors;

    protected array $rawData;

    /**
     * "data" is an object: {"ScanSheetRefs": {"Errors": [{"Ref", "Error", "Number"}], "Success": [{"Ref", "Number"}]}}.
     * A repeated delete keeps the envelope successful, lists the scan sheet in "Errors" ("Реєстр видалено") and adds
     * the warning code SCAN_SHEET_ALREADY_DELETED; such scan sheets are reported as already deleted, not as errors.
     */
    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $data = NovaPoshtaDataItem::fromArray($envelope->getData());
        $result = NovaPoshtaDataItem::fromArray($data->getArray(self::RESULT_KEY));
        $isRepeatedDelete = in_array(
            NovaPoshtaWarningCode::SCAN_SHEET_ALREADY_DELETED,
            $envelope->getWarningCodes(),
            true,
        );

        $alreadyDeletedRefs = [];
        $errors = $result->getMessages('Errors');
        if ($isRepeatedDelete) {
            $alreadyDeletedRefs = self::collectRefs($result->getItems('Errors'));
            $errors = [];
        }

        return static::fromArray([
            'deletedRefs' => self::collectRefs($result->getItems('Success')),
            'alreadyDeletedRefs' => $alreadyDeletedRefs,
            'errors' => $errors,
            'rawData' => $envelope->getData(),
        ]);
    }

    /**
     * @param  NovaPoshtaDataItem[]  $scanSheetItems
     * @return string[]
     */
    private static function collectRefs(array $scanSheetItems): array
    {
        $refs = [];
        foreach ($scanSheetItems as $scanSheetItem) {
            $ref = $scanSheetItem->findString('Ref');
            if ($ref === null) {
                continue;
            }

            $refs[] = $ref;
        }

        return $refs;
    }

    /**
     * @return string[]
     */
    public function getDeletedRefs(): array
    {
        return $this->deletedRefs;
    }

    /**
     * @return string[]
     */
    public function getAlreadyDeletedRefs(): array
    {
        return $this->alreadyDeletedRefs;
    }

    /**
     * @return string[]
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getRawData(): array
    {
        return $this->rawData;
    }
}
