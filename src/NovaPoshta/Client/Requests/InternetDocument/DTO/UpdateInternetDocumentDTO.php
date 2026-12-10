<?php

/**
 * Description of UpdateInternetDocumentDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument\DTO;

use Dots\Data\DTO;

class UpdateInternetDocumentDTO extends DTO
{
    protected string $ref;

    protected SaveInternetDocumentDTO $document;

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getDocument(): SaveInternetDocumentDTO
    {
        return $this->document;
    }
}
