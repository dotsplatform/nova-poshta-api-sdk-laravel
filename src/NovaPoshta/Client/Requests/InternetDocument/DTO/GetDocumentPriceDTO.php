<?php

/**
 * Description of GetDocumentPriceDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument\DTO;

use Dots\Data\DTO;

class GetDocumentPriceDTO extends DTO
{
    protected string $citySender;

    protected string $cityRecipient;

    protected string $serviceType;

    protected string $cargoType;

    protected float $weightKg;

    protected float $cost;

    protected int $seatsAmount = 1;

    /** @var OptionsSeatDTO[] */
    protected array $optionsSeat = [];

    protected ?float $afterpaymentOnGoodsCost = null;

    protected ?string $dateTime = null;

    /**
     * Sender counterparty ref. Nova Poshta needs it for a price with payment control
     * (AfterpaymentOnGoodsCost) when it cannot find the sender from the API key (error 20000300442).
     */
    protected ?string $sender = null;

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

    public function getCargoType(): string
    {
        return $this->cargoType;
    }

    public function getWeightKg(): float
    {
        return $this->weightKg;
    }

    public function getCost(): float
    {
        return $this->cost;
    }

    public function getSeatsAmount(): int
    {
        return $this->seatsAmount;
    }

    /**
     * @return OptionsSeatDTO[]
     */
    public function getOptionsSeat(): array
    {
        return $this->optionsSeat;
    }

    public function getAfterpaymentOnGoodsCost(): ?float
    {
        return $this->afterpaymentOnGoodsCost;
    }

    public function getDateTime(): ?string
    {
        return $this->dateTime;
    }

    public function getSender(): ?string
    {
        return $this->sender;
    }
}
