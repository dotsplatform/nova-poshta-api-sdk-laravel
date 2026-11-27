<?php

/**
 * Description of NovaPoshtaApiException.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Exceptions;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Exception;
use Throwable;

class NovaPoshtaApiException extends Exception
{
    public function __construct(
        private readonly NovaPoshtaEnvelope $envelope,
        string $message = '',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function getEnvelope(): NovaPoshtaEnvelope
    {
        return $this->envelope;
    }

    /**
     * @return string[]
     */
    public function getErrorCodes(): array
    {
        return $this->envelope->getErrorCodes();
    }

    /**
     * @return string[]
     */
    public function getErrors(): array
    {
        return $this->envelope->getErrors();
    }

    /**
     * @return string[]
     */
    public function getWarnings(): array
    {
        return $this->envelope->getWarnings();
    }

    public function hasErrorCode(string $errorCode): bool
    {
        return in_array($errorCode, $this->getErrorCodes(), true);
    }
}
