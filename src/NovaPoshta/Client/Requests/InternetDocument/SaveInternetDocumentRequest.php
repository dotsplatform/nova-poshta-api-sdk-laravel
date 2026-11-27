<?php

/**
 * Description of SaveInternetDocumentRequest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaModelName;
use Dots\NovaPoshta\Client\Requests\BaseNovaPoshtaRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;
use Dots\NovaPoshta\Client\Responses\InternetDocument\SavedInternetDocumentDTO;
use Saloon\Http\Response;

class SaveInternetDocumentRequest extends BaseNovaPoshtaRequest
{
    private const string CALLED_METHOD = 'save';

    private const string NEW_ADDRESS_FLAG = '1';

    public function __construct(
        private readonly SaveInternetDocumentDTO $dto,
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
        return array_merge(
            $this->buildShipmentProperties(),
            $this->buildSenderProperties(),
            $this->buildRecipientProperties(),
            $this->buildAdditionalProperties(),
        );
    }

    private function buildShipmentProperties(): array
    {
        return [
            'PayerType' => $this->dto->getPayerType(),
            'PaymentMethod' => $this->dto->getPaymentMethod(),
            'DateTime' => $this->dto->getDateTime(),
            'CargoType' => $this->dto->getCargoType(),
            'ServiceType' => $this->dto->getServiceType(),
            'Weight' => $this->dto->getWeightKg(),
            'VolumeGeneral' => $this->dto->getVolumeGeneralCubicMeters(),
            'SeatsAmount' => $this->dto->getSeatsAmount(),
            'OptionsSeat' => $this->buildOptionsSeat(),
            'Description' => $this->dto->getDescription(),
            'Cost' => $this->dto->getCost(),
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

    private function buildSenderProperties(): array
    {
        return [
            'CitySender' => $this->dto->getCitySender(),
            'Sender' => $this->dto->getSender(),
            'SenderAddress' => $this->dto->getSenderAddress(),
            'ContactSender' => $this->dto->getContactSender(),
            'SendersPhone' => $this->dto->getSendersPhone(),
        ];
    }

    private function buildRecipientProperties(): array
    {
        return [
            'CityRecipient' => $this->dto->getCityRecipient(),
            'Recipient' => $this->dto->getRecipient(),
            'RecipientAddress' => $this->dto->getRecipientAddress(),
            'ContactRecipient' => $this->dto->getContactRecipient(),
            'RecipientsPhone' => $this->dto->getRecipientsPhone(),
            'NewAddress' => $this->buildNewAddressFlag(),
            'RecipientType' => $this->dto->getRecipientType(),
            'RecipientName' => $this->dto->getRecipientName(),
            'RecipientCityName' => $this->dto->getRecipientCityName(),
            'RecipientArea' => $this->dto->getRecipientArea(),
            'RecipientAreaRegions' => $this->dto->getRecipientAreaRegions(),
            'RecipientAddressName' => $this->dto->getRecipientAddressName(),
            'RecipientHouse' => $this->dto->getRecipientHouse(),
            'RecipientFlat' => $this->dto->getRecipientFlat(),
            'SettlementType' => $this->dto->getSettlementType(),
            'RecipientWarehouseIndex' => $this->dto->getRecipientWarehouseIndex(),
        ];
    }

    private function buildNewAddressFlag(): ?string
    {
        if (! $this->dto->isNewAddress()) {
            return null;
        }

        return self::NEW_ADDRESS_FLAG;
    }

    private function buildAdditionalProperties(): array
    {
        return [
            'InfoRegClientBarcodes' => $this->dto->getInfoRegClientBarcodes(),
            'AdditionalInformation' => $this->dto->getAdditionalInformation(),
            'AfterpaymentOnGoodsCost' => $this->dto->getAfterpaymentOnGoodsCost(),
        ];
    }

    public function createDtoFromResponse(Response $response): SavedInternetDocumentDTO
    {
        return SavedInternetDocumentDTO::fromEnvelope(NovaPoshtaEnvelope::fromResponse($response));
    }
}
