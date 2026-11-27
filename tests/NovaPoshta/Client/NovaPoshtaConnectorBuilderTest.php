<?php

/**
 * Description of NovaPoshtaConnectorBuilderTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client;

use Tests\TestCase;

class NovaPoshtaConnectorBuilderTest extends TestCase
{
    public function testBuildExpectsDefaultBaseUrlFromPackageConfig(): void
    {
        $connector = $this->getNovaPoshtaConnectorBuilder()->build('some-key');

        $this->assertSame('https://api.novaposhta.ua/v2.0/json/', $connector->resolveBaseUrl());
        $this->assertTrue($connector->hasApiKey());
    }

    public function testBuildExpectsConnectorWithoutKeyForPublicDirectories(): void
    {
        $connector = $this->getNovaPoshtaConnectorBuilder()->build(null);

        $this->assertFalse($connector->hasApiKey());
    }
}
