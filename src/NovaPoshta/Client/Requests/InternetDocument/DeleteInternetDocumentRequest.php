<?php

/**
 * Description of DeleteInternetDocumentRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\InternetDocument\DeletedInternetDocumentsDTO;
use InvalidArgumentException;
use Saloon\Http\Response;

class DeleteInternetDocumentRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'delete';

    /**
     * @param  string[]  $documentRefs
     */
    public function __construct(
        private readonly array $documentRefs,
    ) {
        if (empty($this->documentRefs)) {
            throw new InvalidArgumentException('At least one document Ref is required to delete internet documents');
        }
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
            'DocumentRefs' => array_values($this->documentRefs),
        ];
    }

    public function createDtoFromResponse(Response $response): DeletedInternetDocumentsDTO
    {
        return DeletedInternetDocumentsDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
