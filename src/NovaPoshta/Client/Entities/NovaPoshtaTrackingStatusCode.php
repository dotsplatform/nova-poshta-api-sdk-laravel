<?php

/**
 * Description of NovaPoshtaTrackingStatusCode.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

class NovaPoshtaTrackingStatusCode
{
    public const int CREATED = 1;

    public const int DELETED = 2;

    public const int NOT_FOUND = 3;

    public const int IN_SENDER_CITY = 4;

    public const int IN_TRANSIT = 5;

    public const int IN_RECIPIENT_CITY = 6;

    public const int AT_RECIPIENT_WAREHOUSE = 7;

    public const int AT_RECIPIENT_POSTOMAT = 8;

    public const int RECEIVED = 9;

    public const int RECEIVED_MONEY_TRANSFER_SENT = 10;

    public const int RECEIVED_MONEY_TRANSFER_PAID = 11;

    public const int BEING_ASSEMBLED = 12;

    public const int IN_SENDER_CITY_ALTERNATIVE = 41;

    public const int POSTOMAT_DELIVERY_IMPOSSIBLE = 99;

    public const int OUT_FOR_COURIER_DELIVERY = 101;

    public const int REFUSED_BY_RECIPIENT = 102;

    public const int REFUSED_RETURN_CREATED = 103;

    public const int ADDRESS_CHANGED = 104;

    public const int STORAGE_STOPPED = 105;

    public const int RECEIVED_RETURN_CREATED = 106;

    public const int REFUSED_RETURN_IN_PROGRESS = 108;

    public const int COURIER_DELIVERY_FAILED = 111;

    public const int DELIVERY_DATE_POSTPONED = 112;

    public const int POSTOMAT_STORAGE_EXPIRED = 113;
}
