<?php

/**
 * Description of GetDocumentDeliveryDateRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\GetDocumentDeliveryDateDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\DocumentDeliveryDateDTO;
use Saloon\Http\Response;

class GetDocumentDeliveryDateRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'getDocumentDeliveryDate';

    public function __construct(
        private readonly GetDocumentDeliveryDateDTO $dto,
    ) {
    }

    protected function getModelName(): string
    {
        return NovaPoshtaModelName::INTERNET_DOCUMENT;
    }

    protected function getCalledMethod(): string
    {
        return self::CALLED_METHOD;
    }

    protected function getMethodProperties(): array
    {
        return [
            'CitySender' => $this->dto->getCitySender(),
            'CityRecipient' => $this->dto->getCityRecipient(),
            'ServiceType' => $this->dto->getServiceType(),
            'DateTime' => $this->dto->getDateTime(),
        ];
    }

    public function createDtoFromResponse(Response $response): DocumentDeliveryDateDTO
    {
        return DocumentDeliveryDateDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
