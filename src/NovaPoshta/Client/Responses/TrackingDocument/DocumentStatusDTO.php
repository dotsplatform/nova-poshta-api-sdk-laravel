<?php

/**
 * Description of DocumentStatusDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\TrackingDocument;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class DocumentStatusDTO extends DTO
{
    protected string $number;

    protected int $statusCode;

    protected string $status;

    protected string $documentRef;

    protected string $dateCreated;

    protected string $scheduledDeliveryDate;

    protected string $actualDeliveryDate;

    protected string $recipientDateTime;

    protected string $trackingUpdateDate;

    protected string $warehouseRecipient;

    protected string $warehouseRecipientRef;

    protected string $cityRecipient;

    protected ?float $documentCost;

    protected ?float $amountToPay;

    protected ?float $amountPaid;

    protected ?float $afterpaymentOnGoodsCost;

    protected string $paymentStatus;

    protected string $undeliveryReasons;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'number' => $item->getString('Number'),
            'statusCode' => $item->getInt('StatusCode'),
            'status' => $item->getString('Status'),
            'documentRef' => $item->getString('RefEW'),
            'dateCreated' => $item->getString('DateCreated'),
            'scheduledDeliveryDate' => $item->getString('ScheduledDeliveryDate'),
            'actualDeliveryDate' => $item->getString('ActualDeliveryDate'),
            'recipientDateTime' => $item->getString('RecipientDateTime'),
            'trackingUpdateDate' => $item->getString('TrackingUpdateDate'),
            'warehouseRecipient' => $item->getString('WarehouseRecipient'),
            'warehouseRecipientRef' => $item->getString('WarehouseRecipientRef'),
            'cityRecipient' => $item->getString('CityRecipient'),
            'documentCost' => $item->findFloat('DocumentCost'),
            'amountToPay' => $item->findFloat('AmountToPay'),
            'amountPaid' => $item->findFloat('AmountPaid'),
            'afterpaymentOnGoodsCost' => $item->findFloat('AfterpaymentOnGoodsCost'),
            'paymentStatus' => $item->getString('PaymentStatus'),
            'undeliveryReasons' => $item->getString('UndeliveryReasons'),
        ]);
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getDocumentRef(): string
    {
        return $this->documentRef;
    }

    public function getDateCreated(): string
    {
        return $this->dateCreated;
    }

    public function getScheduledDeliveryDate(): string
    {
        return $this->scheduledDeliveryDate;
    }

    public function getActualDeliveryDate(): string
    {
        return $this->actualDeliveryDate;
    }

    public function getRecipientDateTime(): string
    {
        return $this->recipientDateTime;
    }

    public function getTrackingUpdateDate(): string
    {
        return $this->trackingUpdateDate;
    }

    public function getWarehouseRecipient(): string
    {
        return $this->warehouseRecipient;
    }

    public function getWarehouseRecipientRef(): string
    {
        return $this->warehouseRecipientRef;
    }

    public function getCityRecipient(): string
    {
        return $this->cityRecipient;
    }

    public function getDocumentCost(): ?float
    {
        return $this->documentCost;
    }

    public function getAmountToPay(): ?float
    {
        return $this->amountToPay;
    }

    public function getAmountPaid(): ?float
    {
        return $this->amountPaid;
    }

    public function getAfterpaymentOnGoodsCost(): ?float
    {
        return $this->afterpaymentOnGoodsCost;
    }

    public function getPaymentStatus(): string
    {
        return $this->paymentStatus;
    }

    public function getUndeliveryReasons(): string
    {
        return $this->undeliveryReasons;
    }
}
