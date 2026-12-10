<?php

/**
 * Description of ScanSheetDocumentWarningDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\ScanSheet;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class ScanSheetDocumentWarningDTO extends DTO
{
    protected string $documentRef;

    protected string $documentNumber;

    protected string $warning;

    protected ?string $scanSheetNumber;

    public static function fromDataItem(NovaPoshtaDataItem $warningItem): static
    {
        return static::fromArray([
            'documentRef' => $warningItem->getString('Ref'),
            'documentNumber' => $warningItem->getString('Number'),
            'warning' => $warningItem->getString('Warning'),
            'scanSheetNumber' => $warningItem->findString('ScanSheetNumber'),
        ]);
    }

    public function getDocumentRef(): string
    {
        return $this->documentRef;
    }

    public function getDocumentNumber(): string
    {
        return $this->documentNumber;
    }

    public function getWarning(): string
    {
        return $this->warning;
    }

    public function getScanSheetNumber(): ?string
    {
        return $this->scanSheetNumber;
    }

    public function isAlreadyInScanSheet(): bool
    {
        return $this->scanSheetNumber !== null;
    }
}
