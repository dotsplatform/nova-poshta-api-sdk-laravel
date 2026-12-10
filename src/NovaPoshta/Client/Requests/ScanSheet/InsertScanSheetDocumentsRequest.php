<?php

/**
 * Description of InsertScanSheetDocumentsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\ScanSheet;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\ScanSheet\DTO\InsertScanSheetDocumentsDTO;
use Dots\NovaPoshta\Client\Responses\ScanSheet\InsertedScanSheetDTO;
use InvalidArgumentException;
use Saloon\Http\Response;

class InsertScanSheetDocumentsRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'insertDocuments';

    public function __construct(
        private readonly InsertScanSheetDocumentsDTO $dto,
    ) {
        if (empty($this->dto->getDocumentRefs())) {
            throw new InvalidArgumentException('At least one document Ref is required to insert documents into a scan sheet');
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
            'DocumentRefs' => array_values($this->dto->getDocumentRefs()),
            'Ref' => $this->dto->getScanSheetRef(),
            'Date' => $this->resolveDate(),
        ];
    }

    /**
     * Nova Poshta rejects a Date for an existing scan sheet ("Date must be empty. Date is change").
     */
    private function resolveDate(): ?string
    {
        if ($this->dto->isAddingToExistingScanSheet()) {
            return null;
        }

        return $this->dto->getDate();
    }

    public function createDtoFromResponse(Response $response): InsertedScanSheetDTO
    {
        return InsertedScanSheetDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
