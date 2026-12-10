<?php

/**
 * Description of InternetDocumentMethodPropertiesBuilder.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument\Builders;

use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;

class InternetDocumentMethodPropertiesBuilder
{
    private const string NEW_ADDRESS_FLAG = '1';

    public function build(SaveInternetDocumentDTO $document): array
    {
        return array_merge(
            $this->buildShipmentProperties($document),
            $this->buildSenderProperties($document),
            $this->buildRecipientProperties($document),
            $this->buildAdditionalProperties($document),
        );
    }

    private function buildShipmentProperties(SaveInternetDocumentDTO $document): array
    {
        return [
            'PayerType' => $document->getPayerType(),
            'PaymentMethod' => $document->getPaymentMethod(),
            'DateTime' => $document->getDateTime(),
            'CargoType' => $document->getCargoType(),
            'ServiceType' => $document->getServiceType(),
            'Weight' => $document->getWeightKg(),
            'VolumeGeneral' => $document->getVolumeGeneralCubicMeters(),
            'SeatsAmount' => $document->getSeatsAmount(),
            'OptionsSeat' => $this->buildOptionsSeat($document),
            'Description' => $document->getDescription(),
            'Cost' => $document->getCost(),
        ];
    }

    private function buildOptionsSeat(SaveInternetDocumentDTO $document): ?array
    {
        $optionsSeat = [];
        foreach ($document->getOptionsSeat() as $seat) {
            $optionsSeat[] = $seat->toMethodProperties();
        }

        if (empty($optionsSeat)) {
            return null;
        }

        return $optionsSeat;
    }

    private function buildSenderProperties(SaveInternetDocumentDTO $document): array
    {
        return [
            'CitySender' => $document->getCitySender(),
            'Sender' => $document->getSender(),
            'SenderAddress' => $document->getSenderAddress(),
            'ContactSender' => $document->getContactSender(),
            'SendersPhone' => $document->getSendersPhone(),
        ];
    }

    private function buildRecipientProperties(SaveInternetDocumentDTO $document): array
    {
        return [
            'CityRecipient' => $document->getCityRecipient(),
            'Recipient' => $document->getRecipient(),
            'RecipientAddress' => $document->getRecipientAddress(),
            'ContactRecipient' => $document->getContactRecipient(),
            'RecipientsPhone' => $document->getRecipientsPhone(),
            'NewAddress' => $this->buildNewAddressFlag($document),
            'RecipientType' => $document->getRecipientType(),
            'RecipientName' => $document->getRecipientName(),
            'RecipientCityName' => $document->getRecipientCityName(),
            'RecipientArea' => $document->getRecipientArea(),
            'RecipientAreaRegions' => $document->getRecipientAreaRegions(),
            'RecipientAddressName' => $document->getRecipientAddressName(),
            'RecipientHouse' => $document->getRecipientHouse(),
            'RecipientFlat' => $document->getRecipientFlat(),
            'SettlementType' => $document->getSettlementType(),
            'RecipientWarehouseIndex' => $document->getRecipientWarehouseIndex(),
        ];
    }

    private function buildNewAddressFlag(SaveInternetDocumentDTO $document): ?string
    {
        if (! $document->isNewAddress()) {
            return null;
        }

        return self::NEW_ADDRESS_FLAG;
    }

    private function buildAdditionalProperties(SaveInternetDocumentDTO $document): array
    {
        return [
            'InfoRegClientBarcodes' => $document->getInfoRegClientBarcodes(),
            'AdditionalInformation' => $document->getAdditionalInformation(),
            'AfterpaymentOnGoodsCost' => $document->getAfterpaymentOnGoodsCost(),
        ];
    }
}
