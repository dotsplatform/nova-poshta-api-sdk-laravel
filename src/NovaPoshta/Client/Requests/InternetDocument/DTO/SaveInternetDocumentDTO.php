<?php

/**
 * Description of SaveInternetDocumentDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Requests\InternetDocument\DTO;

use Dots\Data\DTO;

class SaveInternetDocumentDTO extends DTO
{
    protected string $payerType;

    protected string $paymentMethod;

    protected string $dateTime;

    protected string $cargoType;

    protected string $serviceType;

    protected float $weightKg;

    protected ?float $volumeGeneralCubicMeters = null;

    protected int $seatsAmount = 1;

    /** @var OptionsSeatDTO[] */
    protected array $optionsSeat = [];

    protected string $description;

    protected float $cost;

    protected string $citySender;

    protected string $sender;

    protected string $senderAddress;

    protected string $contactSender;

    protected string $sendersPhone;

    protected ?string $cityRecipient = null;

    protected ?string $recipient = null;

    protected ?string $recipientAddress = null;

    protected ?string $contactRecipient = null;

    protected string $recipientsPhone;

    protected bool $newAddress = false;

    protected ?string $recipientType = null;

    protected ?string $recipientName = null;

    protected ?string $recipientCityName = null;

    protected ?string $recipientArea = null;

    protected ?string $recipientAreaRegions = null;

    protected ?string $recipientAddressName = null;

    protected ?string $recipientHouse = null;

    protected ?string $recipientFlat = null;

    protected ?string $settlementType = null;

    protected ?string $recipientWarehouseIndex = null;

    protected ?string $infoRegClientBarcodes = null;

    protected ?string $additionalInformation = null;

    protected ?float $afterpaymentOnGoodsCost = null;

    public function getPayerType(): string
    {
        return $this->payerType;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    public function getDateTime(): string
    {
        return $this->dateTime;
    }

    public function getCargoType(): string
    {
        return $this->cargoType;
    }

    public function getServiceType(): string
    {
        return $this->serviceType;
    }

    public function getWeightKg(): float
    {
        return $this->weightKg;
    }

    public function getVolumeGeneralCubicMeters(): ?float
    {
        return $this->volumeGeneralCubicMeters;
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCost(): float
    {
        return $this->cost;
    }

    public function getCitySender(): string
    {
        return $this->citySender;
    }

    public function getSender(): string
    {
        return $this->sender;
    }

    public function getSenderAddress(): string
    {
        return $this->senderAddress;
    }

    public function getContactSender(): string
    {
        return $this->contactSender;
    }

    public function getSendersPhone(): string
    {
        return $this->sendersPhone;
    }

    public function getCityRecipient(): ?string
    {
        return $this->cityRecipient;
    }

    public function getRecipient(): ?string
    {
        return $this->recipient;
    }

    public function getRecipientAddress(): ?string
    {
        return $this->recipientAddress;
    }

    public function getContactRecipient(): ?string
    {
        return $this->contactRecipient;
    }

    public function getRecipientsPhone(): string
    {
        return $this->recipientsPhone;
    }

    public function isNewAddress(): bool
    {
        return $this->newAddress;
    }

    public function getRecipientType(): ?string
    {
        return $this->recipientType;
    }

    public function getRecipientName(): ?string
    {
        return $this->recipientName;
    }

    public function getRecipientCityName(): ?string
    {
        return $this->recipientCityName;
    }

    public function getRecipientArea(): ?string
    {
        return $this->recipientArea;
    }

    public function getRecipientAreaRegions(): ?string
    {
        return $this->recipientAreaRegions;
    }

    public function getRecipientAddressName(): ?string
    {
        return $this->recipientAddressName;
    }

    public function getRecipientHouse(): ?string
    {
        return $this->recipientHouse;
    }

    public function getRecipientFlat(): ?string
    {
        return $this->recipientFlat;
    }

    public function getSettlementType(): ?string
    {
        return $this->settlementType;
    }

    public function getRecipientWarehouseIndex(): ?string
    {
        return $this->recipientWarehouseIndex;
    }

    public function getInfoRegClientBarcodes(): ?string
    {
        return $this->infoRegClientBarcodes;
    }

    public function getAdditionalInformation(): ?string
    {
        return $this->additionalInformation;
    }

    public function getAfterpaymentOnGoodsCost(): ?float
    {
        return $this->afterpaymentOnGoodsCost;
    }
}
