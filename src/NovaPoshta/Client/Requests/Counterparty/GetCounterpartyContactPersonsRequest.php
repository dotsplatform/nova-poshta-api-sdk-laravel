<?php

/**
 * Description of GetCounterpartyContactPersonsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Counterparty;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\Counterparty\GetCounterpartyContactPersonsResponseDTO;
use Saloon\Http\Response;

class GetCounterpartyContactPersonsRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'getCounterpartyContactPersons';

    public function __construct(
        private readonly string $counterpartyRef,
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
            'Ref' => $this->counterpartyRef,
            'Page' => $this->page,
        ];
    }

    public function createDtoFromResponse(Response $response): GetCounterpartyContactPersonsResponseDTO
    {
        return GetCounterpartyContactPersonsResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
