<?php

/**
 * Description of NovaPoshtaWarningCode.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

class NovaPoshtaWarningCode
{
    public const string DATE_TIME_SET_TO_CURRENT = '30000200880';

    /**
     * ScanSheet.deleteScanSheet of a scan sheet that is already deleted: the envelope stays successful and the scan
     * sheet comes back in "Errors" with "Реєстр видалено".
     */
    public const string SCAN_SHEET_ALREADY_DELETED = '30001302603';
}
