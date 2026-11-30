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

    public function testGetRequestTimeoutExpectsConfiguredSeconds(): void
    {
        config()->set('nova-poshta-api-sdk.timeout_seconds', 7);

        $this->assertSame(7.0, $this->buildConnector()->getRequestTimeout());
    }
}
