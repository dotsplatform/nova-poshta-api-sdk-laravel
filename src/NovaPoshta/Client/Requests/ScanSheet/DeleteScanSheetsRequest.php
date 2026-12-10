<?php

/**
 * Description of DeleteScanSheetsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\ScanSheet;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Responses\ScanSheet\DeletedScanSheetsDTO;
use InvalidArgumentException;
use Saloon\Http\Response;

class DeleteScanSheetsRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'deleteScanSheet';

    /**
     * @param  string[]  $scanSheetRefs
     */
    public function __construct(
        private readonly array $scanSheetRefs,
    ) {
        if (empty($this->scanSheetRefs)) {
            throw new InvalidArgumentException('At least one scan sheet Ref is required to delete scan sheets');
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
            'ScanSheetRefs' => array_values($this->scanSheetRefs),
        ];
    }

    public function createDtoFromResponse(Response $response): DeletedScanSheetsDTO
    {
        return DeletedScanSheetsDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
