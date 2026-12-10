<?php

/**
 * Description of UpdateInternetDocumentRequestTest.php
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
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\UpdateInternetDocumentDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\UpdateInternetDocumentRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class UpdateInternetDocumentRequestTest extends TestCase
{
    public function testUpdateInternetDocumentExpectsUpdateMethodWithRefAndDocumentProperties(): void
    {
        NovaPoshtaResponseMocker::mockUpdateInternetDocument();

        $this->buildConnector()->updateInternetDocument($this->makeUpdate());

        $this->assertSame('InternetDocument', $this->getLastSentBody()['modelName']);
        $this->assertSame('update', $this->getLastSentBody()['calledMethod']);

        $methodProperties = $this->getLastSentMethodProperties();
        $this->assertSame('5c3e6b7a-cb11-11ee-a60f-48df37b921db', $methodProperties['Ref']);
        $this->assertSame(2, $methodProperties['SeatsAmount']);
        $this->assertCount(2, $methodProperties['OptionsSeat']);
        $this->assertSame(3.5, $methodProperties['Weight']);
        $this->assertSame('1', $methodProperties['NewAddress']);
        $this->assertSame('Франко Іван Якович', $methodProperties['RecipientName']);
        $this->assertArrayNotHasKey('CityRecipient', $methodProperties);
    }

    public function testUpdateInternetDocumentExpectsUpdatedDocumentWithSameNumber(): void
    {
        NovaPoshtaResponseMocker::mockUpdateInternetDocument(['CostOnSite' => 110]);

        $updatedDocument = $this->buildConnector()->updateInternetDocument($this->makeUpdate());

        $this->assertSame('5c3e6b7a-cb11-11ee-a60f-48df37b921db', $updatedDocument->getRef());
        $this->assertSame('20450123456789', $updatedDocument->getIntDocNumber());
        $this->assertSame(110.0, $updatedDocument->getCostOnSite());
    }

    public function testUpdateInternetDocumentExpectsExceptionWhenNovaPoshtaRefusesTheUpdate(): void
    {
        NovaPoshtaResponseMocker::mockError(
            UpdateInternetDocumentRequest::class,
            ['20000300227'],
            ['Document can not be updated'],
        );

        $this->expectException(NovaPoshtaApiException::class);
        $this->expectExceptionMessage('Document can not be updated');

        $this->buildConnector()->updateInternetDocument($this->makeUpdate());
    }

    private function makeUpdate(): UpdateInternetDocumentDTO
    {
        return UpdateInternetDocumentDTO::fromArray([
            'ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
            'document' => SaveInternetDocumentDTO::fromArray([
                'payerType' => NovaPoshtaPayerType::RECIPIENT,
                'paymentMethod' => NovaPoshtaPaymentMethod::CASH,
                'dateTime' => '27.11.2026',
                'cargoType' => NovaPoshtaCargoType::PARCEL,
                'serviceType' => NovaPoshtaServiceType::WAREHOUSE_WAREHOUSE,
                'weightKg' => 3.5,
                'seatsAmount' => 2,
                'optionsSeat' => [
                    OptionsSeatDTO::fromArray(['weightKg' => 1.5, 'lengthCm' => 30, 'widthCm' => 20, 'heightCm' => 10]),
                    OptionsSeatDTO::fromArray(['weightKg' => 2.0, 'lengthCm' => 40, 'widthCm' => 30, 'heightCm' => 20]),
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
                'recipientName' => 'Франко Іван Якович',
                'recipientCityName' => 'Львів',
                'recipientArea' => 'Львівська',
                'recipientAddressName' => '5',
            ]),
        ]);
    }
}
