<?php

/**
 * Description of WarehouseTypeDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class WarehouseTypeDTO extends DTO
{
    protected string $ref;

    protected string $description;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'ref' => $item->getString('Ref'),
            'description' => $item->getString('Description'),
        ]);
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
