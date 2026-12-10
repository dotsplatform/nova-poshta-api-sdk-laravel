<?php

/**
 * Description of PrintMarkingsRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\Print;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaPrintForm;
use Dots\NovaPoshta\Client\Responses\Print\NovaPoshtaPrintedFileDTO;
use InvalidArgumentException;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class PrintMarkingsRequest extends Request
{
    private const string MARKING_85X85_ENDPOINT_TEMPLATE = '/orders/printMarking85x85/orders[]/%s/type/pdf8/apiKey/%s';

    private const string MARKING_100X100_ZEBRA_ENDPOINT_TEMPLATE = '/orders/printMarking100x100/orders[]/%s/type/pdf/zebra/zebra/apiKey/%s';

    private const array ENDPOINT_TEMPLATES_BY_FORM = [
        NovaPoshtaPrintForm::MARKING_85X85 => self::MARKING_85X85_ENDPOINT_TEMPLATE,
        NovaPoshtaPrintForm::MARKING_100X100_ZEBRA => self::MARKING_100X100_ZEBRA_ENDPOINT_TEMPLATE,
    ];

    private const string DOCUMENT_NUMBERS_SEPARATOR = ',';

    protected Method $method = Method::GET;

    /**
     * @param  string[]  $documentNumbers
     */
    public function __construct(
        private readonly array $documentNumbers,
        private readonly string $form,
        private readonly string $apiKey,
    ) {
        if (empty($this->documentNumbers)) {
            throw new InvalidArgumentException('At least one document number is required to print markings');
        }

        if (! isset(self::ENDPOINT_TEMPLATES_BY_FORM[$this->form])) {
            throw new InvalidArgumentException("Nova Poshta marking print form [$this->form] is not supported");
        }
    }

    public function resolveEndpoint(): string
    {
        return sprintf(
            self::ENDPOINT_TEMPLATES_BY_FORM[$this->form],
            implode(self::DOCUMENT_NUMBERS_SEPARATOR, $this->documentNumbers),
            $this->apiKey,
        );
    }

    public function createDtoFromResponse(Response $response): NovaPoshtaPrintedFileDTO
    {
        return NovaPoshtaPrintedFileDTO::fromResponse($response);
    }
}
