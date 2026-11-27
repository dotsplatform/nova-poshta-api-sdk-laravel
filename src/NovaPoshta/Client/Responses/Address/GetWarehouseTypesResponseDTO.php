<?php

/**
 * Description of GetWarehouseTypesResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class GetWarehouseTypesResponseDTO extends DTO
{
    /** @var WarehouseTypeDTO[] */
    protected array $warehouseTypes;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $warehouseTypes = [];
        foreach ($envelope->getItems() as $warehouseTypeItem) {
            $warehouseTypes[] = WarehouseTypeDTO::fromDataItem($warehouseTypeItem);
        }

        return static::fromArray([
            'warehouseTypes' => $warehouseTypes,
        ]);
    }

    /**
     * @return WarehouseTypeDTO[]
     */
    public function getWarehouseTypes(): array
    {
        return $this->warehouseTypes;
    }
}
