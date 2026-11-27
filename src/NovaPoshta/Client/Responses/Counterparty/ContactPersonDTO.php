<?php

/**
 * Description of ContactPersonDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Counterparty;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaDataItem;

class ContactPersonDTO extends DTO
{
    protected string $ref;

    protected string $description;

    protected string $firstName;

    protected string $lastName;

    protected string $middleName;

    protected string $phones;

    protected string $email;

    public static function fromDataItem(NovaPoshtaDataItem $item): static
    {
        return static::fromArray([
            'ref' => $item->getString('Ref'),
            'description' => $item->getString('Description'),
            'firstName' => $item->getString('FirstName'),
            'lastName' => $item->getString('LastName'),
            'middleName' => $item->getString('MiddleName'),
            'phones' => $item->getString('Phones'),
            'email' => $item->getString('Email'),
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

    public function getPhones(): string
    {
        return $this->phones;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
