<?php

/**
 * Description of WarehouseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class WarehouseDTO extends DTO
{
    private const string RECEIVING_LIMITATIONS_KEY = 'ReceivingLimitationsOnDimensions';

    protected string $ref;

    protected string $siteKey;

    protected string $number;

    protected string $description;

    protected string $shortAddress;

    protected string $typeOfWarehouseRef;

    protected string $categoryOfWarehouse;

    protected string $cityRef;

    protected string $cityDescription;

    protected string $settlementRef;

    protected string $settlementDescription;

    protected string $settlementAreaDescription;

    protected ?float $latitude;

    protected ?float $longitude;

    protected string $postalCode;

    protected string $warehouseIndex;

    protected ?float $totalMaxWeightAllowedKg;

    protected ?float $placeMaxWeightAllowedKg;

    protected ?float $maxDeclaredCost;

    protected WarehouseDimensionsDTO $receivingLimitationsOnDimensions;

    protected string $warehouseStatus;

    protected bool $denyToSelect;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        $receivingLimitations = NovaPoshtaDataItem::fromArray($item->getArray(self::RECEIVING_LIMITATIONS_KEY));

        return static::fromArray([
            'ref' => $item->getString('Ref'),
            'siteKey' => $item->getString('SiteKey'),
            'number' => $item->getString('Number'),
            'description' => $item->getString('Description'),
            'shortAddress' => $item->getString('ShortAddress'),
            'typeOfWarehouseRef' => $item->getString('TypeOfWarehouse'),
            'categoryOfWarehouse' => $item->getString('CategoryOfWarehouse'),
            'cityRef' => $item->getString('CityRef'),
            'cityDescription' => $item->getString('CityDescription'),
            'settlementRef' => $item->getString('SettlementRef'),
            'settlementDescription' => $item->getString('SettlementDescription'),
            'settlementAreaDescription' => $item->getString('SettlementAreaDescription'),
            'latitude' => $item->findFloat('Latitude'),
            'longitude' => $item->findFloat('Longitude'),
            'postalCode' => $item->getString('PostalCodeUA'),
            'warehouseIndex' => $item->getString('WarehouseIndex'),
            'totalMaxWeightAllowedKg' => self::findPositiveFloat($item, 'TotalMaxWeightAllowed'),
            'placeMaxWeightAllowedKg' => self::findPositiveFloat($item, 'PlaceMaxWeightAllowed'),
            'maxDeclaredCost' => self::findPositiveFloat($item, 'MaxDeclaredCost'),
            'receivingLimitationsOnDimensions' => WarehouseDimensionsDTO::fromDataItem($receivingLimitations),
            'warehouseStatus' => $item->getString('WarehouseStatus'),
            'denyToSelect' => $item->getBool('DenyToSelect'),
        ]);
    }

    /**
     * Nova Poshta sends "0" when a warehouse has no limit.
     */
    private static function findPositiveFloat(NovaPoshtaDataItem $item, string $key): ?float
    {
        $value = $item->findFloat($key);
        if ($value === null) {
            return null;
        }

        if ($value <= 0) {
            return null;
        }

        return $value;
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getSiteKey(): string
    {
        return $this->siteKey;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getShortAddress(): string
    {
        return $this->shortAddress;
    }

    public function getTypeOfWarehouseRef(): string
    {
        return $this->typeOfWarehouseRef;
    }

    public function getCategoryOfWarehouse(): string
    {
        return $this->categoryOfWarehouse;
    }

    public function getCityRef(): string
    {
        return $this->cityRef;
    }

    public function getCityDescription(): string
    {
        return $this->cityDescription;
    }

    public function getSettlementRef(): string
    {
        return $this->settlementRef;
    }

    public function getSettlementDescription(): string
    {
        return $this->settlementDescription;
    }

    public function getSettlementAreaDescription(): string
    {
        return $this->settlementAreaDescription;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getWarehouseIndex(): string
    {
        return $this->warehouseIndex;
    }

    public function getTotalMaxWeightAllowedKg(): ?float
    {
        return $this->totalMaxWeightAllowedKg;
    }

    public function getPlaceMaxWeightAllowedKg(): ?float
    {
        return $this->placeMaxWeightAllowedKg;
    }

    public function getMaxDeclaredCost(): ?float
    {
        return $this->maxDeclaredCost;
    }

    public function getReceivingLimitationsOnDimensions(): WarehouseDimensionsDTO
    {
        return $this->receivingLimitationsOnDimensions;
    }

    public function getWarehouseStatus(): string
    {
        return $this->warehouseStatus;
    }

    public function isDenyToSelect(): bool
    {
        return $this->denyToSelect;
    }
}
