<?php

/**
 * Description of SearchSettlementStreetsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address\DTO;

use Dots\Data\DTO;

class SearchSettlementStreetsDTO extends DTO
{
    protected string $streetName;

    protected string $settlementRef;

    protected int $limit = 50;

    public function getStreetName(): string
    {
        return $this->streetName;
    }

    public function getSettlementRef(): string
    {
        return $this->settlementRef;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }
}
