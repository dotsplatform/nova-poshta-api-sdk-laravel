<?php

/**
 * Description of SearchSettlementStreetsResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class SearchSettlementStreetsResponseDTO extends DTO
{
    private const string TOTAL_COUNT_KEY = 'TotalCount';

    private const string ADDRESSES_KEY = 'Addresses';

    protected int $totalCount;

    /** @var SettlementStreetDTO[] */
    protected array $streets;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $searchResult = $envelope->getFirstItem();

        $streets = [];
        foreach ($searchResult->getItems(self::ADDRESSES_KEY) as $streetItem) {
            $streets[] = SettlementStreetDTO::fromDataItem($streetItem);
        }

        return static::fromArray([
            'totalCount' => $searchResult->getInt(self::TOTAL_COUNT_KEY),
            'streets' => $streets,
        ]);
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return SettlementStreetDTO[]
     */
    public function getStreets(): array
    {
        return $this->streets;
    }
}
