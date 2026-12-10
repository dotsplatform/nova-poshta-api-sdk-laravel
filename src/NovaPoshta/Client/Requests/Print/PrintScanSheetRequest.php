<?php

/**
 * Description of PrintScanSheetRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Print;

use Dots\NovaPoshta\Client\Responses\Print\NovaPoshtaPrintedFileDTO;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class PrintScanSheetRequest extends Request
{
    private const string ENDPOINT_TEMPLATE = '/scanSheet/printScanSheet/refs[]/%s/type/pdf/apiKey/%s';

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $scanSheetRef,
        private readonly string $apiKey,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf(self::ENDPOINT_TEMPLATE, $this->scanSheetRef, $this->apiKey);
    }

    public function createDtoFromResponse(Response $response): NovaPoshtaPrintedFileDTO
    {
        return NovaPoshtaPrintedFileDTO::fromResponse($response);
    }
}
