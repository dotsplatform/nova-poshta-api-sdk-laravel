<?php

/**
 * Description of NovaPoshtaErrorCode.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

class NovaPoshtaErrorCode
{
    public const string USER_UNDEFINED = '20000101582';

    public const string API_KEY_EXPIRED = '20000201204';

    public const string DOCUMENTS_LIMIT_EXCEEDED = '20001401153';

    public const string PRINT_FAILED = 'print_failed';

    /**
     * InternetDocument.update of a waybill that was printed in any form: "Document is already printed".
     */
    public const string DOCUMENT_PRINTED = '20000200154';

    /**
     * InternetDocument.update of a waybill whose scan sheet (register) was printed: "scanSheet already printed".
     */
    public const string SCAN_SHEET_PRINTED = '20000201481';

    /**
     * InternetDocument.delete refused. Shared by "Document already deleted <number>" and "Document is register
     * <number>", so the per-document message tells the two apart.
     */
    public const string DELETION_REFUSED = '20000201173';

    /**
     * InternetDocument.save / update to a postomat with more than one seat: "Must be one OptionsSeat".
     */
    public const string POSTOMAT_SINGLE_SEAT_REQUIRED = '20000200215';

    /**
     * InternetDocument.update of a deleted waybill: "Document already deleted. Update denied".
     */
    public const string DELETED_DOCUMENT_UPDATE_DENIED = '20000204044';
}
