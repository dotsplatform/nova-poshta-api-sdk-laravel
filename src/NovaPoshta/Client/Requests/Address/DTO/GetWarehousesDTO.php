<?php

/**
 * Description of GetWarehousesDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address\DTO;

use Dots\Data\DTO;

class GetWarehousesDTO extends DTO
{
    protected ?string $cityRef = null;

    protected ?string $settlementRef = null;

    protected ?string $findByString = null;

    protected ?string $typeOfWarehouseRef = null;

    protected ?string $warehouseRef = null;

    protected ?string $language = null;

    protected int $page = 1;

    protected int $limit = 500;

    public function getCityRef(): ?string
    {
        return $this->cityRef;
    }

    public function getSettlementRef(): ?string
    {
        return $this->settlementRef;
    }

    public function getFindByString(): ?string
    {
        return $this->findByString;
    }

    public function getTypeOfWarehouseRef(): ?string
    {
        return $this->typeOfWarehouseRef;
    }

    public function getWarehouseRef(): ?string
    {
        return $this->warehouseRef;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }
}
