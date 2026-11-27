<?php

/**
 * Description of SearchSettlementStreetsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementStreetsDTO;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\Address\SearchSettlementStreetsResponseDTO;
use Saloon\Http\Response;

class SearchSettlementStreetsRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'searchSettlementStreets';

    public function __construct(
        private readonly SearchSettlementStreetsDTO $dto,
    ) {
    }

    protected function getModelName(): string
    {
        return NovaPoshtaModelName::ADDRESS;
    }

    protected function getCalledMethod(): string
    {
        return self::CALLED_METHOD;
    }

    protected function getMethodProperties(): array
    {
        return [
            'StreetName' => $this->dto->getStreetName(),
            'SettlementRef' => $this->dto->getSettlementRef(),
            'Limit' => $this->dto->getLimit(),
        ];
    }

    public function createDtoFromResponse(Response $response): SearchSettlementStreetsResponseDTO
    {
        return SearchSettlementStreetsResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
