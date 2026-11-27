<?php

/**
 * Description of WarehouseDimensionsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class WarehouseDimensionsDTO extends DTO
{
    protected float $widthCm;

    protected float $heightCm;

    protected float $lengthCm;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'widthCm' => $item->getFloat('Width'),
            'heightCm' => $item->getFloat('Height'),
            'lengthCm' => $item->getFloat('Length'),
        ]);
    }

    public function getWidthCm(): float
    {
        return $this->widthCm;
    }

    public function getHeightCm(): float
    {
        return $this->heightCm;
    }

    public function getLengthCm(): float
    {
        return $this->lengthCm;
    }
}
