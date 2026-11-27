<?php

/**
 * Description of SearchSettlementsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address\DTO;

use Dots\Data\DTO;

class SearchSettlementsDTO extends DTO
{
    protected string $cityName;

    protected int $page = 1;

    protected int $limit = 50;

    public function getCityName(): string
    {
        return $this->cityName;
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
