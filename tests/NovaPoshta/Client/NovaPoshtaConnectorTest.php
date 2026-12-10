<?php

/**
 * Description of NovaPoshtaConnectorTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client;

use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\Address\DTO\SearchSettlementsDTO;
use Dots\NovaPoshta\Client\Requests\Address\SearchSettlementsRequest;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\SaveInternetDocumentDTO;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DTO\UpdateInternetDocumentDTO;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Tests\TestCase;

class NovaPoshtaConnectorTest extends TestCase
{
    public function testSendExpectsEnvelopeWithApiKeyModelNameAndCalledMethod(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlements();

        $this->buildConnector()->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'київ']));

        $sentBody = $this->getLastSentBody();
        $this->assertSame('test-nova-poshta-api-key', $sentBody['apiKey']);
        $this->assertSame('Address', $sentBody['modelName']);
        $this->assertSame('searchSettlements', $sentBody['calledMethod']);
        $this->assertSame('київ', $sentBody['methodProperties']['CityName']);
    }

    public function testSendExpectsNoApiKeyWhenConnectorIsBuiltWithoutKey(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlements();

        $this->buildConnector(null)->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'київ']));

        $this->assertArrayNotHasKey('apiKey', $this->getLastSentBody());
    }

    public function testSendExpectsPostToConfiguredBaseUrl(): void
    {
        NovaPoshtaResponseMocker::mockSearchSettlements();

        $this->buildConnector()->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'київ']));

        $lastPendingRequest = MockClient::getGlobal()?->getLastPendingRequest();
        $this->assertSame('POST', $lastPendingRequest?->getMethod()->value);
        $this->assertSame('https://api.novaposhta.ua/v2.0/json/', $lastPendingRequest->getUrl());
    }

    public function testSendExpectsExceptionWithCodesWhenEnvelopeIsNotSuccessful(): void
    {
        NovaPoshtaResponseMocker::mockError(
            SearchSettlementsRequest::class,
            ['20000201204'],
            ['API key expired'],
        );

        try {
            $this->buildConnector()->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'київ']));
            $this->fail('NovaPoshtaApiException was expected');
        } catch (NovaPoshtaApiException $exception) {
            $this->assertSame(['20000201204'], $exception->getErrorCodes());
            $this->assertSame(['API key expired'], $exception->getErrors());
            $this->assertTrue($exception->hasErrorCode('20000201204'));
            $this->assertSame('API key expired', $exception->getMessage());
        }
    }

    public function testSendExpectsExceptionWhenGatewayReturnsHtmlError(): void
    {
        MockClient::global([
            SearchSettlementsRequest::class => MockResponse::make('<html>Bad Gateway</html>', 502),
        ]);

        $this->expectException(NovaPoshtaApiException::class);
        $this->expectExceptionCode(502);

        $this->buildConnector()->searchSettlements(SearchSettlementsDTO::fromArray(['cityName' => 'київ']));
    }

    public function testUpdateInternetDocumentExpectsUpdateEnvelopeWithApiKeyAndRef(): void
    {
        NovaPoshtaResponseMocker::mockUpdateInternetDocument();

        $updatedDocument = $this->buildConnector()->updateInternetDocument(UpdateInternetDocumentDTO::fromArray([
            'ref' => '5c3e6b7a-cb11-11ee-a60f-48df37b921db',
            'document' => SaveInternetDocumentDTO::fromArray([
                'payerType' => 'Recipient',
                'paymentMethod' => 'Cash',
                'dateTime' => '27.11.2026',
                'cargoType' => 'Parcel',
                'serviceType' => 'WarehouseWarehouse',
                'weightKg' => 1.5,
                'description' => 'Товари',
                'cost' => 500,
                'citySender' => 'sender-city-ref',
                'sender' => 'sender-counterparty-ref',
                'senderAddress' => 'sender-warehouse-ref',
                'contactSender' => 'sender-contact-ref',
                'sendersPhone' => '380671234567',
                'recipientsPhone' => '380501234567',
            ]),
        ]));

        $sentBody = $this->getLastSentBody();
        $this->assertSame('test-nova-poshta-api-key', $sentBody['apiKey']);
        $this->assertSame('InternetDocument', $sentBody['modelName']);
        $this->assertSame('update', $sentBody['calledMethod']);
        $this->assertSame('5c3e6b7a-cb11-11ee-a60f-48df37b921db', $sentBody['methodProperties']['Ref']);
        $this->assertSame('20450123456789', $updatedDocument->getIntDocNumber());
    }

    public function testGetRequestTimeoutExpectsConfiguredSeconds(): void
    {
        config()->set('nova-poshta-api-sdk.timeout_seconds', 7);

        $this->assertSame(7.0, $this->buildConnector()->getRequestTimeout());
    }
}
