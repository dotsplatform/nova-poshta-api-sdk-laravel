<?php

/**
 * Description of InsertScanSheetDocumentsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\ScanSheet\DTO;

use Dots\Data\DTO;

class InsertScanSheetDocumentsDTO extends DTO
{
    /** @var string[] */
    protected array $documentRefs;

    protected ?string $scanSheetRef = null;

    protected ?string $date = null;

    /**
     * @return string[]
     */
    public function getDocumentRefs(): array
    {
        return $this->documentRefs;
    }

    public function getScanSheetRef(): ?string
    {
        return $this->scanSheetRef;
    }

    /**
     * Nova Poshta format: dd.mm.yyyy. Used only when a new scan sheet is created.
     */
    public function getDate(): ?string
    {
        return $this->date;
    }

    public function isAddingToExistingScanSheet(): bool
    {
        return $this->scanSheetRef !== null;
    }
}
