<?php

/**
 * Description of SettlementStreetDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class SettlementStreetDTO extends DTO
{
    protected string $settlementStreetRef;

    protected string $description;

    protected string $present;

    protected string $streetsTypeRef;

    protected string $streetsTypeDescription;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'settlementStreetRef' => $item->getString('SettlementStreetRef'),
            'description' => $item->getString('SettlementStreetDescription'),
            'present' => $item->getString('Present'),
            'streetsTypeRef' => $item->getString('StreetsType'),
            'streetsTypeDescription' => $item->getString('StreetsTypeDescription'),
        ]);
    }

    public function getSettlementStreetRef(): string
    {
        return $this->settlementStreetRef;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPresent(): string
    {
        return $this->present;
    }

    public function getStreetsTypeRef(): string
    {
        return $this->streetsTypeRef;
    }

    public function getStreetsTypeDescription(): string
    {
        return $this->streetsTypeDescription;
    }
}
