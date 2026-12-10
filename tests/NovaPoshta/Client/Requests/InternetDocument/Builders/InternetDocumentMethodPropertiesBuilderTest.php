<?php

/**
 * Description of InternetDocumentMethodPropertiesBuilderTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\InternetDocument\Builders;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaCargoType;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaPayerType;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaPaymentMethod;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaRecipientType;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaServiceType;
use Dots\NovaPoshta\Client\Requests\InternetDocument\Builders\InternetDocumentMethodPropertiesBuilder;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\OptionsSeatDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;
use Tests\TestCase;

class InternetDocumentMethodPropertiesBuilderTest extends TestCase
{
    private function getInternetDocumentMethodPropertiesBuilder(): InternetDocumentMethodPropertiesBuilder
    {
        return app(InternetDocumentMethodPropertiesBuilder::class);
    }

    public function testBuildExpectsSeatsAmountAndOptionsSeatForEverySeat(): void
    {
        $methodProperties = $this->getInternetDocumentMethodPropertiesBuilder()->build($this->makeDocument([
            'weightKg' => 3.5,
            'seatsAmount' => 2,
            'optionsSeat' => [
                OptionsSeatDTO::fromArray(['weightKg' => 1.5, 'lengthCm' => 30, 'widthCm' => 20, 'heightCm' => 10]),
                OptionsSeatDTO::fromArray(['weightKg' => 2.0, 'lengthCm' => 40, 'widthCm' => 30, 'heightCm' => 20]),
            ],
        ]));

        $this->assertSame(3.5, $methodProperties['Weight']);
        $this->assertSame(2, $methodProperties['SeatsAmount']);
        $this->assertSame([
            [
                'weight' => 1.5,
                'volumetricLength' => 30.0,
                'volumetricWidth' => 20.0,
                'volumetricHeight' => 10.0,
            ],
            [
                'weight' => 2.0,
                'volumetricLength' => 40.0,
                'volumetricWidth' => 30.0,
                'volumetricHeight' => 20.0,
            ],
        ], $methodProperties['OptionsSeat']);
    }

    public function testBuildExpectsNullOptionsSeatWhenNoSeatsAreGiven(): void
    {
        $methodProperties = $this->getInternetDocumentMethodPropertiesBuilder()->build($this->makeDocument([
            'optionsSeat' => [],
        ]));

        $this->assertNull($methodProperties['OptionsSeat']);
        $this->assertSame(1, $methodProperties['SeatsAmount']);
    }

    public function testBuildExpectsNewAddressFlagOnlyForNewAddressFlow(): void
    {
        $newAddressProperties = $this->getInternetDocumentMethodPropertiesBuilder()->build($this->makeDocument());
        $refsProperties = $this->getInternetDocumentMethodPropertiesBuilder()->build($this->makeDocument([
            'newAddress' => false,
            'cityRecipient' => 'recipient-city-ref',
        ]));

        $this->assertSame('1', $newAddressProperties['NewAddress']);
        $this->assertNull($refsProperties['NewAddress']);
        $this->assertSame('recipient-city-ref', $refsProperties['CityRecipient']);
    }

    public function testBuildExpectsSenderRecipientAndAdditionalProperties(): void
    {
        $methodProperties = $this->getInternetDocumentMethodPropertiesBuilder()->build($this->makeDocument());

        $this->assertSame('sender-counterparty-ref', $methodProperties['Sender']);
        $this->assertSame('380671234567', $methodProperties['SendersPhone']);
        $this->assertSame('Шевченко Тарас Григорович', $methodProperties['RecipientName']);
        $this->assertSame('380501234567', $methodProperties['RecipientsPhone']);
        $this->assertSame('100245', $methodProperties['InfoRegClientBarcodes']);
        $this->assertSame(1250.5, $methodProperties['AfterpaymentOnGoodsCost']);
    }

    private function makeDocument(array $overrides = []): SaveInternetDocumentDTO
    {
        return SaveInternetDocumentDTO::fromArray(array_merge([
            'payerType' => NovaPoshtaPayerType::RECIPIENT,
            'paymentMethod' => NovaPoshtaPaymentMethod::CASH,
            'dateTime' => '27.11.2026',
            'cargoType' => NovaPoshtaCargoType::PARCEL,
            'serviceType' => NovaPoshtaServiceType::WAREHOUSE_WAREHOUSE,
            'weightKg' => 1.5,
            'seatsAmount' => 1,
            'optionsSeat' => [
                OptionsSeatDTO::fromArray(['weightKg' => 1.5, 'lengthCm' => 30, 'widthCm' => 20, 'heightCm' => 10]),
            ],
            'description' => 'Товари',
            'cost' => 1250.5,
            'citySender' => 'sender-city-ref',
            'sender' => 'sender-counterparty-ref',
            'senderAddress' => 'sender-warehouse-ref',
            'contactSender' => 'sender-contact-ref',
            'sendersPhone' => '380671234567',
            'recipientsPhone' => '380501234567',
            'newAddress' => true,
            'recipientType' => NovaPoshtaRecipientType::PRIVATE_PERSON,
            'recipientName' => 'Шевченко Тарас Григорович',
            'recipientCityName' => 'Київ',
            'recipientArea' => 'Київська',
            'recipientAddressName' => '1',
            'infoRegClientBarcodes' => '100245',
            'afterpaymentOnGoodsCost' => 1250.5,
        ], $overrides));
    }
}
