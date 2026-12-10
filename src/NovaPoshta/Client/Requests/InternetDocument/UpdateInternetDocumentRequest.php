<?php

/**
 * Description of UpdateInternetDocumentRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\Builders\InternetDocumentMethodPropertiesBuilder;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\UpdateInternetDocumentDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\SavedInternetDocumentDTO;
use Saloon\Http\Response;

class UpdateInternetDocumentRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'update';

    public function __construct(
        private readonly UpdateInternetDocumentDTO $dto,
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
        $documentProperties = $this->getMethodPropertiesBuilder()->build($this->dto->getDocument());

        return array_merge(
            ['Ref' => $this->dto->getRef()],
            $documentProperties,
        );
    }

    public function createDtoFromResponse(Response $response): SavedInternetDocumentDTO
    {
        return SavedInternetDocumentDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
