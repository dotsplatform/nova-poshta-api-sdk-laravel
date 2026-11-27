<?php

/**
 * Description of DocumentDeliveryDateDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\InternetDocument;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class DocumentDeliveryDateDTO extends DTO
{
    private const string DELIVERY_DATE_KEY = 'DeliveryDate';

    protected string $deliveryDate;

    protected string $timezone;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $deliveryDate = NovaPoshtaDataItem::fromArray(
            $envelope->getFirstItem()->getArray(self::DELIVERY_DATE_KEY),
        );

        return static::fromArray([
            'deliveryDate' => $deliveryDate->getString('date'),
            'timezone' => $deliveryDate->getString('timezone'),
        ]);
    }

    /**
     * Nova Poshta format: "Y-m-d H:i:s.u" in the returned timezone.
     */
    public function getDeliveryDate(): string
    {
        return $this->deliveryDate;
    }

    public function getTimezone(): string
    {
        return $this->timezone;
    }
}
