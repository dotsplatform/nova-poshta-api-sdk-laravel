<?php

/**
 * Description of GetWarehouseTypesRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\Address\GetWarehouseTypesResponseDTO;
use Saloon\Http\Response;

class GetWarehouseTypesRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'getWarehouseTypes';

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
        return [];
    }

    public function createDtoFromResponse(Response $response): GetWarehouseTypesResponseDTO
    {
        return GetWarehouseTypesResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
