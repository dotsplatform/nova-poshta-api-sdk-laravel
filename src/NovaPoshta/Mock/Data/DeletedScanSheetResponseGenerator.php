<?php

/**
 * Description of DeletedScanSheetResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class DeletedScanSheetResponseGenerator
{
    private const string SCAN_SHEET_NUMBER = '105-00012345';

    private const string ALREADY_DELETED_ERROR = 'Реєстр видалено';

    /**
     * The "data" object of ScanSheet.deleteScanSheet.
     *
     * @param  string[]  $deletedScanSheetRefs
     * @param  array<int, array<string, string>>  $errorItems  [{Ref, Error, Number}]
     */
    public static function generate(array $deletedScanSheetRefs, array $errorItems = []): array
    {
        $successItems = [];
        foreach ($deletedScanSheetRefs as $deletedScanSheetRef) {
            $successItems[] = [
                'Ref' => $deletedScanSheetRef,
                'Number' => self::SCAN_SHEET_NUMBER,
            ];
        }

        return [
            'ScanSheetRefs' => [
                'Errors' => $errorItems,
                'Success' => $successItems,
            ],
        ];
    }

    /**
     * @param  string[]  $alreadyDeletedScanSheetRefs
     */
    public static function generateAlreadyDeleted(array $alreadyDeletedScanSheetRefs): array
    {
        $errorItems = [];
        foreach ($alreadyDeletedScanSheetRefs as $alreadyDeletedScanSheetRef) {
            $errorItems[] = [
                'Ref' => $alreadyDeletedScanSheetRef,
                'Error' => self::ALREADY_DELETED_ERROR,
                'Number' => self::SCAN_SHEET_NUMBER,
            ];
        }

        return self::generate([], $errorItems);
    }
}
