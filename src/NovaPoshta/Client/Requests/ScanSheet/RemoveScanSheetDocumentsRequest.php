<?php

/**
 * Description of RemoveScanSheetDocumentsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\ScanSheet;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\ScanSheet\RemovedScanSheetDocumentsDTO;
use InvalidArgumentException;
use Saloon\Http\Response;

class RemoveScanSheetDocumentsRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'removeDocuments';

    /**
     * @param  string[]  $documentRefs
     */
    public function __construct(
        private readonly string $scanSheetRef,
        private readonly array $documentRefs,
    ) {
        if (empty($this->documentRefs)) {
            throw new InvalidArgumentException('At least one document Ref is required to remove documents from a scan sheet');
        }
    }

    protected function getModelName(): string
    {
        return NovaPoshtaModelName::SCAN_SHEET;
    }

    protected function getCalledMethod(): string
    {
        return self::CALLED_METHOD;
    }

    protected function getMethodProperties(): array
    {
        return [
            'DocumentRefs' => array_values($this->documentRefs),
            'Ref' => $this->scanSheetRef,
        ];
    }

    public function createDtoFromResponse(Response $response): RemovedScanSheetDocumentsDTO
    {
        return RemovedScanSheetDocumentsDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
