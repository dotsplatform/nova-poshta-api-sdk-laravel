<?php

/**
 * Description of GetDocumentDeliveryDateDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument\DTO;

use Dots\Data\DTO;

class GetDocumentDeliveryDateDTO extends DTO
{
    protected string $citySender;

    protected string $cityRecipient;

    protected string $serviceType;

    protected string $dateTime;

    public function getCitySender(): string
    {
        return $this->citySender;
    }

    public function getCityRecipient(): string
    {
        return $this->cityRecipient;
    }

    public function getServiceType(): string
    {
        return $this->serviceType;
    }

    public function getDateTime(): string
    {
        return $this->dateTime;
    }
}
