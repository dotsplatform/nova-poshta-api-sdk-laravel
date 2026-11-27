<?php

/**
 * Description of NovaPoshtaConnectorBuilder.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client;

class NovaPoshtaConnectorBuilder
{
    public function build(?string $apiKey): NovaPoshtaConnector
    {
        return new NovaPoshtaConnector(
            $apiKey,
            config()->string('nova-poshta-api-sdk.base_url'),
            config()->integer('nova-poshta-api-sdk.timeout_seconds'),
        );
    }
}
