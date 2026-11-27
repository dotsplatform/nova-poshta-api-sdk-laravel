<?php

/**
 * Description of GetCounterpartyContactPersonsResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Counterparty;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class GetCounterpartyContactPersonsResponseDTO extends DTO
{
    protected int $totalCount;

    /** @var ContactPersonDTO[] */
    protected array $contactPersons;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $contactPersons = [];
        foreach ($envelope->getItems() as $contactPersonItem) {
            $contactPersons[] = ContactPersonDTO::fromDataItem($contactPersonItem);
        }

        return static::fromArray([
            'totalCount' => $envelope->getTotalCount(),
            'contactPersons' => $contactPersons,
        ]);
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return ContactPersonDTO[]
     */
    public function getContactPersons(): array
    {
        return $this->contactPersons;
    }
}
