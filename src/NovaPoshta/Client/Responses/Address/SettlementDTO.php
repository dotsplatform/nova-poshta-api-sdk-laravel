<?php

/**
 * Description of SettlementDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class SettlementDTO extends DTO
{
    protected string $ref;

    protected string $deliveryCityRef;

    protected string $present;

    protected string $mainDescription;

    protected string $area;

    protected string $region;

    protected string $settlementTypeCode;

    protected int $warehousesCount;

    protected bool $addressDeliveryAllowed;

    protected bool $streetsAvailable;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'ref' => $item->getString('Ref'),
            'deliveryCityRef' => $item->getString('DeliveryCity'),
            'present' => $item->getString('Present'),
            'mainDescription' => $item->getString('MainDescription'),
            'area' => $item->getString('Area'),
            'region' => $item->getString('Region'),
            'settlementTypeCode' => $item->getString('SettlementTypeCode'),
            'warehousesCount' => $item->getInt('Warehouses'),
            'addressDeliveryAllowed' => $item->getBool('AddressDeliveryAllowed'),
            'streetsAvailable' => $item->getBool('StreetsAvailability'),
        ]);
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getDeliveryCityRef(): string
    {
        return $this->deliveryCityRef;
    }

    public function getPresent(): string
    {
        return $this->present;
    }

    public function getMainDescription(): string
    {
        return $this->mainDescription;
    }

    public function getArea(): string
    {
        return $this->area;
    }

    public function getRegion(): string
    {
        return $this->region;
    }

    public function getSettlementTypeCode(): string
    {
        return $this->settlementTypeCode;
    }

    public function getWarehousesCount(): int
    {
        return $this->warehousesCount;
    }

    public function isAddressDeliveryAllowed(): bool
    {
        return $this->addressDeliveryAllowed;
    }

    public function isStreetsAvailable(): bool
    {
        return $this->streetsAvailable;
    }
}
