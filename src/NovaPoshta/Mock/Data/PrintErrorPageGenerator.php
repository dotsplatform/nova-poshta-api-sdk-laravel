<?php

/**
 * Description of PrintErrorPageGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class PrintErrorPageGenerator
{
    public static function generate(): string
    {
        return '<!DOCTYPE html><html><body>Документ не знайдено або ключ API недійсний</body></html>';
    }
}
