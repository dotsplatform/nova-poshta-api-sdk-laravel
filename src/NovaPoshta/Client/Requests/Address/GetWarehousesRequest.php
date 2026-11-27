<?php

/**
 * Description of GetWarehousesRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Address;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\Address\DTO\GetWarehousesDTO;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\Address\GetWarehousesResponseDTO;
use Saloon\Http\Response;

class GetWarehousesRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'getWarehouses';

    public function __construct(
        private readonly GetWarehousesDTO $dto,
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
            'CityRef' => $this->dto->getCityRef(),
            'SettlementRef' => $this->dto->getSettlementRef(),
            'FindByString' => $this->dto->getFindByString(),
            'TypeOfWarehouseRef' => $this->dto->getTypeOfWarehouseRef(),
            'Ref' => $this->dto->getWarehouseRef(),
            'Language' => $this->dto->getLanguage(),
            'Page' => $this->dto->getPage(),
            'Limit' => $this->dto->getLimit(),
        ];
    }

    public function createDtoFromResponse(Response $response): GetWarehousesResponseDTO
    {
        return GetWarehousesResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
