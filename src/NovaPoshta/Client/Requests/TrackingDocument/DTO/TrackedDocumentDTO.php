<?php

/**
 * Description of TrackedDocumentDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\TrackingDocument\DTO;

use Dots\Data\DTO;

class TrackedDocumentDTO extends DTO
{
    protected string $documentNumber;

    protected ?string $phone = null;

    public function getDocumentNumber(): string
    {
        return $this->documentNumber;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function toMethodProperties(): array
    {
        return array_filter([
            'DocumentNumber' => $this->documentNumber,
            'Phone' => $this->phone,
        ], fn (?string $value) => $value !== null);
    }
}
