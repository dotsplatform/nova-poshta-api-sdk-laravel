<?php

/**
 * Description of TestCase.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests;

use Dots\NovaPoshta\Client\NovaPoshtaConnector;
use Dots\NovaPoshta\Client\NovaPoshtaConnectorBuilder;
use Dots\NovaPoshta\NovaPoshtaServiceProvider;
use Orchestra\Testbench\TestCase as LaravelTestCase;
use RuntimeException;
use Saloon\Http\Faking\MockClient;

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

    protected function buildConnector(?string $apiKey = self::TEST_API_KEY): NovaPoshtaConnector
    {
        return $this->getNovaPoshtaConnectorBuilder()->build($apiKey);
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
}
