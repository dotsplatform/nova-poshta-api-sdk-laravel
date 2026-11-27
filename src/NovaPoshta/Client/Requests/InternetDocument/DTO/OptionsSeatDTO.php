<?php

/**
 * Description of OptionsSeatDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument\DTO;

use Dots\Data\DTO;

class OptionsSeatDTO extends DTO
{
    protected float $weightKg;

    protected float $lengthCm;

    protected float $widthCm;

    protected float $heightCm;

    public function getWeightKg(): float
    {
        return $this->weightKg;
    }

    public function getLengthCm(): float
    {
        return $this->lengthCm;
    }

    public function getWidthCm(): float
    {
        return $this->widthCm;
    }

    public function getHeightCm(): float
    {
        return $this->heightCm;
    }

    public function toMethodProperties(): array
    {
        return [
            'weight' => $this->weightKg,
            'volumetricLength' => $this->lengthCm,
            'volumetricWidth' => $this->widthCm,
            'volumetricHeight' => $this->heightCm,
        ];
    }
}
