<?php

/**
 * Description of GetWarehousesResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class GetWarehousesResponseDTO extends DTO
{
    protected int $totalCount;

    /** @var WarehouseDTO[] */
    protected array $warehouses;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $warehouses = [];
        foreach ($envelope->getItems() as $warehouseItem) {
            $warehouses[] = WarehouseDTO::fromDataItem($warehouseItem);
        }

        return static::fromArray([
            'totalCount' => $envelope->getTotalCount(),
            'warehouses' => $warehouses,
        ]);
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return WarehouseDTO[]
     */
    public function getWarehouses(): array
    {
        return $this->warehouses;
    }
}
