<?php

/**
 * Description of SavedInternetDocumentDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\InternetDocument;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class SavedInternetDocumentDTO extends DTO
{
    protected string $ref;

    protected string $intDocNumber;

    protected ?float $costOnSite;

    protected string $estimatedDeliveryDate;

    protected string $typeDocument;

    /** @var string[] */
    protected array $warningCodes;

    /** @var string[] */
    protected array $warnings;

    protected array $rawData;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $documentItem = $envelope->getFirstItem();

        return static::fromArray([
            'ref' => $documentItem->getString('Ref'),
            'intDocNumber' => $documentItem->getString('IntDocNumber'),
            'costOnSite' => $documentItem->findFloat('CostOnSite'),
            'estimatedDeliveryDate' => $documentItem->getString('EstimatedDeliveryDate'),
            'typeDocument' => $documentItem->getString('TypeDocument'),
            'warningCodes' => $envelope->getWarningCodes(),
            'warnings' => $envelope->getWarnings(),
            'rawData' => $envelope->getDataItems()[0] ?? [],
        ]);
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getIntDocNumber(): string
    {
        return $this->intDocNumber;
    }

    public function getCostOnSite(): ?float
    {
        return $this->costOnSite;
    }

    /**
     * Nova Poshta format: dd.mm.yyyy.
     */
    public function getEstimatedDeliveryDate(): string
    {
        return $this->estimatedDeliveryDate;
    }

    public function getTypeDocument(): string
    {
        return $this->typeDocument;
    }

    /**
     * @return string[]
     */
    public function getWarningCodes(): array
    {
        return $this->warningCodes;
    }

    /**
     * @return string[]
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }

    public function getRawData(): array
    {
        return $this->rawData;
    }
}
