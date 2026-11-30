<?php

/**
 * Description of BaseNovaPoshtaRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;
use stdClass;

abstract class BaseNovaPoshtaRequest extends Request implements HasBody
{
    use HasJsonBody;

    // Saloon drops the trailing slash of the base URL for an empty endpoint, and Nova Poshta answers
    // "/v2.0/json" with a 301 that turns the POST into a GET without a body ("Data is invalid").
    private const string ENDPOINT = '/';

    protected Method $method = Method::POST;

    abstract protected function getModelName(): string;

    abstract protected function getCalledMethod(): string;

    abstract protected function getMethodProperties(): array;

    public function resolveEndpoint(): string
    {
        return self::ENDPOINT;
    }

    protected function defaultBody(): array
    {
        return [
            'modelName' => $this->getModelName(),
            'calledMethod' => $this->getCalledMethod(),
            'methodProperties' => $this->buildMethodProperties(),
        ];
    }

    /**
     * An empty PHP array is encoded as a JSON list, while Nova Poshta expects
     * methodProperties to always be a JSON object.
     */
    private function buildMethodProperties(): array|stdClass
    {
        $methodProperties = array_filter(
            $this->getMethodProperties(),
            fn (mixed $value) => $value !== null,
        );

        if (empty($methodProperties)) {
            return new stdClass();
        }

        return $methodProperties;
    }
}
