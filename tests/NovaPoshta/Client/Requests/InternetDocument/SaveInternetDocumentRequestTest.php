<?php

/**
 * Description of SaveInternetDocumentRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaCargoType;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaPayerType;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaPaymentMethod;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaRecipientType;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaServiceType;
use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\OptionsSeatDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\SaveInternetDocumentRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class SaveInternetDocumentRequestTest extends TestCase
{
    public function testSaveInternetDocumentExpectsPostomatNewAddressMethodProperties(): void
    {
        NovaPoshtaResponseMocker::mockSaveInternetDocument();

        $this->buildConnector()->saveInternetDocument($this->makePostomatDocument());

        $this->assertSame('InternetDocument', $this->getLastSentBody()['modelName']);
        $this->assertSame('save', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'PayerType' => 'Recipient',
            'PaymentMethod' => 'Cash',
            'DateTime' => '27.11.2026',
            'CargoType' => 'Parcel',
            'ServiceType' => 'WarehousePostomat',
            'Weight' => 1.5,
            'SeatsAmount' => 1,
            'OptionsSeat' => [
                [
                    'weight' => 1.5,
                    'volumetricLength' => 30,
                    'volumetricWidth' => 20,
                    'volumetricHeight' => 10,
                ],
            ],
            'Description' => 'Товари',
            'Cost' => 1250.5,
            'CitySender' => 'sender-city-ref',
            'Sender' => 'sender-counterparty-ref',
            'SenderAddress' => 'sender-warehouse-ref',
            'ContactSender' => 'sender-contact-ref',
            'SendersPhone' => '380671234567',
            'RecipientsPhone' => '380501234567',
            'NewAddress' => '1',
            'RecipientType' => 'PrivatePerson',
            'RecipientName' => 'Шевченко Тарас Григорович',
            'RecipientCityName' => 'Київ',
            'RecipientArea' => 'Київська',
            'RecipientAddressName' => '1001',
            'InfoRegClientBarcodes' => '100245',
            'AfterpaymentOnGoodsCost' => 1250.5,
        ], $this->getLastSentMethodProperties());
    }

    public function testSaveInternetDocumentExpectsNoNewAddressFlagForRefsFlow(): void
    {
        NovaPoshtaResponseMocker::mockSaveInternetDocument();

        $this->buildConnector()->saveInternetDocument($this->makePostomatDocument([
            'newAddress' => false,
            'cityRecipient' => 'recipient-city-ref',
            'recipient' => 'recipient-counterparty-ref',
            'recipientAddress' => 'recipient-warehouse-ref',
            'contactRecipient' => 'recipient-contact-ref',
        ]));

        $methodProperties = $this->getLastSentMethodProperties();
        $this->assertArrayNotHasKey('NewAddress', $methodProperties);
        $this->assertSame('recipient-city-ref', $methodProperties['CityRecipient']);
        $this->assertSame('recipient-warehouse-ref', $methodProperties['RecipientAddress']);
    }

    public function testSaveInternetDocumentExpectsCreatedDocument(): void
    {
        NovaPoshtaResponseMocker::mockSaveInternetDocument([], ['30000200880']);

        $savedDocument = $this->buildConnector()->saveInternetDocument($this->makePostomatDocument());

        $this->assertSame('5c3e6b7a-cb11-11ee-a60f-48df37b921db', $savedDocument->getRef());
        $this->assertSame('20450123456789', $savedDocument->getIntDocNumber());
        $this->assertSame(85.0, $savedDocument->getCostOnSite());
        $this->assertSame('29.11.2026', $savedDocument->getEstimatedDeliveryDate());
        $this->assertSame(['30000200880'], $savedDocument->getWarningCodes());
        $this->assertSame('20450123456789', $savedDocument->getRawData()['IntDocNumber']);
    }

    public function testSaveInternetDocumentExpectsExceptionWithNovaPoshtaErrors(): void
    {
        NovaPoshtaResponseMocker::mockError(
            SaveInternetDocumentRequest::class,
            ['20000900746'],
            ['RecipientsPhone is invalid'],
        );

        $this->expectException(NovaPoshtaApiException::class);
        $this->expectExceptionMessage('RecipientsPhone is invalid');

        $this->buildConnector()->saveInternetDocument($this->makePostomatDocument());
    }

    private function makePostomatDocument(array $overrides = []): SaveInternetDocumentDTO
    {
        return SaveInternetDocumentDTO::fromArray(array_merge([
            'payerType' => NovaPoshtaPayerType::RECIPIENT,
            'paymentMethod' => NovaPoshtaPaymentMethod::CASH,
            'dateTime' => '27.11.2026',
            'cargoType' => NovaPoshtaCargoType::PARCEL,
            'serviceType' => NovaPoshtaServiceType::WAREHOUSE_POSTOMAT,
            'weightKg' => 1.5,
            'seatsAmount' => 1,
            'optionsSeat' => [
                OptionsSeatDTO::fromArray([
                    'weightKg' => 1.5,
                    'lengthCm' => 30,
                    'widthCm' => 20,
                    'heightCm' => 10,
                ]),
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
            'recipientAddressName' => '1001',
            'infoRegClientBarcodes' => '100245',
            'afterpaymentOnGoodsCost' => 1250.5,
        ], $overrides));
    }
}
