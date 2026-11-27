<?php

/**
 * Description of GetCounterpartiesRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Counterparty;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\Counterparty\GetCounterpartiesResponseDTO;
use Saloon\Http\Response;

class GetCounterpartiesRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'getCounterparties';

    public function __construct(
        private readonly string $counterpartyProperty,
        private readonly int $page = 1,
    ) {
    }

    protected function getModelName(): string
    {
        return NovaPoshtaModelName::COUNTERPARTY;
    }

    protected function getCalledMethod(): string
    {
        return self::CALLED_METHOD;
    }

    protected function getMethodProperties(): array
    {
        return [
            'CounterpartyProperty' => $this->counterpartyProperty,
            'Page' => $this->page,
        ];
    }

    public function createDtoFromResponse(Response $response): GetCounterpartiesResponseDTO
    {
        return GetCounterpartiesResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
