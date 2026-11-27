<?php

/**
 * Description of SearchSettlementsResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Address;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class SearchSettlementsResponseDTO extends DTO
{
    private const string TOTAL_COUNT_KEY = 'TotalCount';

    private const string ADDRESSES_KEY = 'Addresses';

    protected int $totalCount;

    /** @var SettlementDTO[] */
    protected array $settlements;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $searchResult = $envelope->getFirstItem();

        $settlements = [];
        foreach ($searchResult->getItems(self::ADDRESSES_KEY) as $settlementItem) {
            $settlements[] = SettlementDTO::fromDataItem($settlementItem);
        }

        return static::fromArray([
            'totalCount' => $searchResult->getInt(self::TOTAL_COUNT_KEY),
            'settlements' => $settlements,
        ]);
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return SettlementDTO[]
     */
    public function getSettlements(): array
    {
        return $this->settlements;
    }
}
