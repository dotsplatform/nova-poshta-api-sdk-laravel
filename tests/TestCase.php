<?php

/**
 * Description of TestCase.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Dots\NovaPoshta\Client\NovaPoshtaConnector;
use Dots\NovaPoshta\Client\NovaPoshtaConnectorBuilder;
use Dots\NovaPoshta\Client\NovaPoshtaPrintConnector;
use Dots\NovaPoshta\Client\NovaPoshtaPrintConnectorBuilder;
use Dots\NovaPoshta\NovaPoshtaServiceProvider;
use GuzzleHttp\Psr7\HttpFactory;
use Orchestra\Testbench\TestCase as LaravelTestCase;
use Psr\Http\Message\RequestInterface;
use RuntimeException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Response;

abstract class TestCase extends LaravelTestCase
{
    protected const string TEST_API_KEY = 'test-nova-poshta-api-key';

    protected function getPackageProviders($app): array
    {
        return [
            NovaPoshtaServiceProvider::class,
        ];
    }

    protected function tearDown(): void
    {
        MockClient::destroyGlobal();

        parent::tearDown();
    }

    protected function getNovaPoshtaConnectorBuilder(): NovaPoshtaConnectorBuilder
    {
        return app(NovaPoshtaConnectorBuilder::class);
    }

    protected function getNovaPoshtaPrintConnectorBuilder(): NovaPoshtaPrintConnectorBuilder
    {
        return app(NovaPoshtaPrintConnectorBuilder::class);
    }

    protected function buildConnector(?string $apiKey = self::TEST_API_KEY): NovaPoshtaConnector
    {
        return $this->getNovaPoshtaConnectorBuilder()->build($apiKey);
    }

    protected function buildPrintConnector(string $apiKey = self::TEST_API_KEY): NovaPoshtaPrintConnector
    {
        return $this->getNovaPoshtaPrintConnectorBuilder()->build($apiKey);
    }

    protected function getLastSentUrl(): string
    {
        $lastPendingRequest = MockClient::getGlobal()?->getLastPendingRequest();
        if ($lastPendingRequest === null) {
            throw new RuntimeException('No request was sent through the global mock client');
        }

        return $lastPendingRequest->getUrl();
    }

    protected function getLastSentEncodedBody(): string
    {
        $lastPendingRequest = MockClient::getGlobal()?->getLastPendingRequest();
        if ($lastPendingRequest === null) {
            throw new RuntimeException('No request was sent through the global mock client');
        }

        return (string) $lastPendingRequest->body();
    }

    protected function getLastSentBody(): array
    {
        return json_decode($this->getLastSentEncodedBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    protected function getLastSentMethodProperties(): array
    {
        return $this->getLastSentBody()['methodProperties'];
    }

    protected function makeResponse(array|string $body): Response
    {
        $httpFactory = new HttpFactory();
        $psrResponse = MockResponse::make($body, 200)->createPsrResponse($httpFactory, $httpFactory);

        return Response::fromPsrResponse(
            $psrResponse,
            $this->createStub(PendingRequest::class),
            $this->createStub(RequestInterface::class),
        );
    }

    protected function makeEnvelope(array $body): NovaPoshtaEnvelope
    {
        return NovaPoshtaEnvelope::fromResponse($this->makeResponse($body));
    }
}
