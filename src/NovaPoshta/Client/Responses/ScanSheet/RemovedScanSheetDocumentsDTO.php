<?php

/**
 * Description of RemovedScanSheetDocumentsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\ScanSheet;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class RemovedScanSheetDocumentsDTO extends DTO
{
    private const string RESULT_KEY = 'DocumentRefs';

    /** @var string[] */
    protected array $removedDocumentRefs;

    /** @var string[] */
    protected array $documentErrors;

    protected array $rawData;

    /**
     * "data" is an object: {"DocumentRefs": {"Errors": [...], "Success": [{"Ref", "Number", "Document"}]}}.
     */
    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $data = NovaPoshtaDataItem::fromArray($envelope->getData());
        $result = NovaPoshtaDataItem::fromArray($data->getArray(self::RESULT_KEY));

        return static::fromArray([
            'removedDocumentRefs' => self::collectSuccessRefs($result),
            'documentErrors' => $result->getMessages('Errors'),
            'rawData' => $envelope->getData(),
        ]);
    }

    /**
     * @return string[]
     */
    private static function collectSuccessRefs(NovaPoshtaDataItem $result): array
    {
        $successRefs = [];
        foreach ($result->getItems('Success') as $successItem) {
            $successRef = $successItem->findString('Ref');
            if ($successRef === null) {
                continue;
            }

            $successRefs[] = $successRef;
        }

        return $successRefs;
    }

    /**
     * @return string[]
     */
    public function getRemovedDocumentRefs(): array
    {
        return $this->removedDocumentRefs;
    }

    /**
     * @return string[]
     */
    public function getDocumentErrors(): array
    {
        return $this->documentErrors;
    }

    public function getRawData(): array
    {
        return $this->rawData;
    }
}
