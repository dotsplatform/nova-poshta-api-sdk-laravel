<?php

/**
 * Description of SaveInternetDocumentRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\Builders\InternetDocumentMethodPropertiesBuilder;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\SavedInternetDocumentDTO;
use Saloon\Http\Response;

class SaveInternetDocumentRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'save';

    public function __construct(
        private readonly SaveInternetDocumentDTO $dto,
    ) {
    }

    protected function getMethodPropertiesBuilder(): InternetDocumentMethodPropertiesBuilder
    {
        return app(InternetDocumentMethodPropertiesBuilder::class);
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
        return $this->getMethodPropertiesBuilder()->build($this->dto);
    }

    public function createDtoFromResponse(Response $response): SavedInternetDocumentDTO
    {
        return SavedInternetDocumentDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
