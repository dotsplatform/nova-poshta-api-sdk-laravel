<?php

/**
 * Description of SearchSettlementsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementsDTO;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\Address\SearchSettlementsResponseDTO;
use Saloon\Http\Response;

class SearchSettlementsRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'searchSettlements';

    public function __construct(
        private readonly SearchSettlementsDTO $dto,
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
            'CityName' => $this->dto->getCityName(),
            'Page' => $this->dto->getPage(),
            'Limit' => $this->dto->getLimit(),
        ];
    }

    public function createDtoFromResponse(Response $response): SearchSettlementsResponseDTO
    {
        return SearchSettlementsResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
