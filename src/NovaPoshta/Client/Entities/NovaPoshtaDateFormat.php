<?php

/**
 * Description of NovaPoshtaDateFormat.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

class NovaPoshtaDateFormat
{
    public const string REQUEST_DATE = 'd.m.Y';

    public const string TRACKING_DATE_TIME = 'd-m-Y H:i:s';

    public const string SCAN_SHEET_DATE_TIME = 'Y-m-d H:i:s';
}
