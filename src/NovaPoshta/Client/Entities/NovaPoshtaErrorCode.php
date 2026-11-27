<?php

/**
 * Description of NovaPoshtaErrorCode.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

class NovaPoshtaErrorCode
{
    public const string USER_UNDEFINED = '20000101582';

    public const string API_KEY_EXPIRED = '20000201204';

    public const string DOCUMENTS_LIMIT_EXCEEDED = '20001401153';
}
