<?php

/**
 * Description of GetCounterpartiesResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Counterparty;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class GetCounterpartiesResponseDTO extends DTO
{
    protected int $totalCount;

    /** @var CounterpartyDTO[] */
    protected array $counterparties;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $counterparties = [];
        foreach ($envelope->getItems() as $counterpartyItem) {
            $counterparties[] = CounterpartyDTO::fromDataItem($counterpartyItem);
        }

        return static::fromArray([
            'totalCount' => $envelope->getTotalCount(),
            'counterparties' => $counterparties,
        ]);
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return CounterpartyDTO[]
     */
    public function getCounterparties(): array
    {
        return $this->counterparties;
    }
}
