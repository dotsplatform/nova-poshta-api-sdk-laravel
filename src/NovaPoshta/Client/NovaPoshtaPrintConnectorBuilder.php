<?php

/**
 * Description of NovaPoshtaPrintConnectorBuilder.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client;

class NovaPoshtaPrintConnectorBuilder
{
    public function build(string $apiKey): NovaPoshtaPrintConnector
    {
        return new NovaPoshtaPrintConnector(
            $apiKey,
            config()->string('nova-poshta-api-sdk.print_base_url'),
            config()->integer('nova-poshta-api-sdk.timeout_seconds'),
        );
    }
}
