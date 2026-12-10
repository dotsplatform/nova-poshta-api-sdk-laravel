<?php

/**
 * Description of PrintInternetDocumentsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Print;

use Dots\NovaPoshta\Client\Responses\Print\NovaPoshtaPrintedFileDTO;
use InvalidArgumentException;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class PrintInternetDocumentsRequest extends Request
{
    private const string ENDPOINT_TEMPLATE = '/orders/printDocument/orders[]/%s/type/pdf/apiKey/%s';

    private const string DOCUMENT_NUMBERS_SEPARATOR = ',';

    protected Method $method = Method::GET;

    /**
     * @param  string[]  $documentNumbers
     */
    public function __construct(
        private readonly array $documentNumbers,
        private readonly string $apiKey,
    ) {
        if (empty($this->documentNumbers)) {
            throw new InvalidArgumentException('At least one document number is required to print internet documents');
        }
    }

    public function resolveEndpoint(): string
    {
        return sprintf(
            self::ENDPOINT_TEMPLATE,
            implode(self::DOCUMENT_NUMBERS_SEPARATOR, $this->documentNumbers),
            $this->apiKey,
        );
    }

    public function createDtoFromResponse(Response $response): NovaPoshtaPrintedFileDTO
    {
        return NovaPoshtaPrintedFileDTO::fromResponse($response);
    }
}
