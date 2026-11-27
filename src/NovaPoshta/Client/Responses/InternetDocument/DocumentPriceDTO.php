<?php

/**
 * Description of DocumentPriceDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\InternetDocument;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class DocumentPriceDTO extends DTO
{
    protected float $cost;

    protected ?float $assessedCost;

    protected ?float $costRedelivery;

    protected ?float $costPack;

    protected ?float $costAfterpaymentOnGoodsCost;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $priceItem = $envelope->getFirstItem();

        return static::fromArray([
            'cost' => $priceItem->getFloat('Cost'),
            'assessedCost' => $priceItem->findFloat('AssessedCost'),
            'costRedelivery' => $priceItem->findFloat('CostRedelivery'),
            'costPack' => $priceItem->findFloat('CostPack'),
            'costAfterpaymentOnGoodsCost' => $priceItem->findFloat('CostAfterpaymentOnGoodsCost'),
        ]);
    }

    public function getCost(): float
    {
        return $this->cost;
    }

    public function getAssessedCost(): ?float
    {
        return $this->assessedCost;
    }

    public function getCostRedelivery(): ?float
    {
        return $this->costRedelivery;
    }

    public function getCostPack(): ?float
    {
        return $this->costPack;
    }

    public function getCostAfterpaymentOnGoodsCost(): ?float
    {
        return $this->costAfterpaymentOnGoodsCost;
    }
}
