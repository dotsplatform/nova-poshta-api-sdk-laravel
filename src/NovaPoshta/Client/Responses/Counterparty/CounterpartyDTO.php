<?php

/**
 * Description of CounterpartyDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Counterparty;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class CounterpartyDTO extends DTO
{
    protected string $ref;

    protected string $description;

    protected string $firstName;

    protected string $lastName;

    protected string $middleName;

    protected string $counterpartyType;

    protected string $ownershipFormDescription;

    protected string $edrpou;

    protected string $cityRef;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'ref' => $item->getString('Ref'),
            'description' => $item->getString('Description'),
            'firstName' => $item->getString('FirstName'),
            'lastName' => $item->getString('LastName'),
            'middleName' => $item->getString('MiddleName'),
            'counterpartyType' => $item->getString('CounterpartyType'),
            'ownershipFormDescription' => $item->getString('OwnershipFormDescription'),
            'edrpou' => $item->getString('EDRPOU'),
            'cityRef' => $item->getString('City'),
        ]);
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getMiddleName(): string
    {
        return $this->middleName;
    }

    public function getCounterpartyType(): string
    {
        return $this->counterpartyType;
    }

    public function getOwnershipFormDescription(): string
    {
        return $this->ownershipFormDescription;
    }

    public function getEdrpou(): string
    {
        return $this->edrpou;
    }

    public function getCityRef(): string
    {
        return $this->cityRef;
    }
}
