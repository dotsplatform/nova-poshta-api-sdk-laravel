<?php

/**
 * Description of GetDocumentPriceRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\GetDocumentPriceDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\DocumentPriceDTO;
use Saloon\Http\Response;

class GetDocumentPriceRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'getDocumentPrice';

    public function __construct(
        private readonly GetDocumentPriceDTO $dto,
    ) {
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
            'Sender' => $this->dto->getSender(),
            'CitySender' => $this->dto->getCitySender(),
            'CityRecipient' => $this->dto->getCityRecipient(),
            'ServiceType' => $this->dto->getServiceType(),
            'CargoType' => $this->dto->getCargoType(),
            'Weight' => $this->dto->getWeightKg(),
            'Cost' => $this->dto->getCost(),
            'SeatsAmount' => $this->dto->getSeatsAmount(),
            'OptionsSeat' => $this->buildOptionsSeat(),
            'AfterpaymentOnGoodsCost' => $this->dto->getAfterpaymentOnGoodsCost(),
            'DateTime' => $this->dto->getDateTime(),
        ];
    }

    private function buildOptionsSeat(): ?array
    {
        $optionsSeat = [];
        foreach ($this->dto->getOptionsSeat() as $seat) {
            $optionsSeat[] = $seat->toMethodProperties();
        }

        if (empty($optionsSeat)) {
            return null;
        }

        return $optionsSeat;
    }

    public function createDtoFromResponse(Response $response): DocumentPriceDTO
    {
        return DocumentPriceDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
