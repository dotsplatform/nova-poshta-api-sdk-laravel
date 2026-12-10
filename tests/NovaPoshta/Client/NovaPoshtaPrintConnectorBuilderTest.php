<?php

/**
 * Description of NovaPoshtaPrintConnectorBuilderTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client;

use Tests\TestCase;

class NovaPoshtaPrintConnectorBuilderTest extends TestCase
{
    public function testBuildExpectsDefaultPrintBaseUrlFromPackageConfig(): void
    {
        $connector = $this->getNovaPoshtaPrintConnectorBuilder()->build('some-key');

        $this->assertSame('https://my.novaposhta.ua', $connector->resolveBaseUrl());
    }

    public function testBuildExpectsConfiguredPrintBaseUrlAndTimeout(): void
    {
        config()->set('nova-poshta-api-sdk.print_base_url', 'https://print.example.test');
        config()->set('nova-poshta-api-sdk.timeout_seconds', 9);

        $connector = $this->buildPrintConnector();

        $this->assertSame('https://print.example.test', $connector->resolveBaseUrl());
        $this->assertSame(9.0, $connector->getRequestTimeout());
    }
}
