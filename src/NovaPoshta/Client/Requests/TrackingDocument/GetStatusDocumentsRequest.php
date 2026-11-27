<?php

/**
 * Description of GetStatusDocumentsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\TrackingDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\TrackingDocument\DTO\TrackedDocumentDTO;
use Dots\NovaPoshta\Client\Responses\TrackingDocument\GetStatusDocumentsResponseDTO;
use InvalidArgumentException;
use Saloon\Http\Response;

class GetStatusDocumentsRequest extends BaseNovaPoshtaRequest
{
    public const int MAX_DOCUMENTS_PER_REQUEST = 100;

    private const string CALLED_METHOD = 'getStatusDocuments';

    /**
     * @param  TrackedDocumentDTO[]  $documents
     */
    public function __construct(
        private readonly array $documents,
    ) {
        $this->assertDocumentsCountIsValid();
    }

    private function assertDocumentsCountIsValid(): void
    {
        if (empty($this->documents)) {
            throw new InvalidArgumentException('At least one document is required to get document statuses');
        }

        if (count($this->documents) > self::MAX_DOCUMENTS_PER_REQUEST) {
            throw new InvalidArgumentException(
                'Nova Poshta accepts at most '.self::MAX_DOCUMENTS_PER_REQUEST.' documents per status request',
            );
        }
    }

    protected function getModelName(): string
    {
        return NovaPoshtaModelName::TRACKING_DOCUMENT;
    }

    protected function getCalledMethod(): string
    {
        return self::CALLED_METHOD;
    }

    protected function getMethodProperties(): array
    {
        $documents = [];
        foreach ($this->documents as $document) {
            $documents[] = $document->toMethodProperties();
        }

        return [
            'Documents' => $documents,
        ];
    }

    public function createDtoFromResponse(Response $response): GetStatusDocumentsResponseDTO
    {
        return GetStatusDocumentsResponseDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
