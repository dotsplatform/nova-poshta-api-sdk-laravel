<?php

/**
 * Description of CounterpartyResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class CounterpartyResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Description' => 'ФОП Іваненко Іван Іванович',
            'Ref' => '0a8e3c6b-1f3d-11ea-8513-b88303659df5',
            'City' => '8d5a980d-391c-11dd-90d9-001a92567626',
            'Counterparty' => '0a8e3c6b-1f3d-11ea-8513-b88303659df5',
            'FirstName' => 'Іван',
            'LastName' => 'Іваненко',
            'MiddleName' => 'Іванович',
            'CounterpartyType' => 'PrivatePerson',
            'OwnershipFormRef' => '',
            'OwnershipFormDescription' => '',
            'EDRPOU' => '',
        ], $data);
    }
}
