<?php

/**
 * Description of ContactPersonResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class ContactPersonResponseGenerator
{
    public static function generate(array $data = []): array
    {
        return array_merge([
            'Description' => 'Іваненко Іван Іванович',
            'Ref' => '3b0e7317-2a6b-11ea-8513-b88303659df5',
            'Phones' => '380671234567',
            'Email' => '',
            'LastName' => 'Іваненко',
            'FirstName' => 'Іван',
            'MiddleName' => 'Іванович',
        ], $data);
    }
}
