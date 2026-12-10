<?php

/**
 * Description of RemovedScanSheetDocumentsResponseGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class RemovedScanSheetDocumentsResponseGenerator
{
    private const string DOCUMENT_NUMBER = '20450123456789';

    /**
     * The "data" object of ScanSheet.removeDocuments.
     *
     * @param  string[]  $removedDocumentRefs
     */
    public static function generate(array $removedDocumentRefs, array $errors = []): array
    {
        $successItems = [];
        foreach ($removedDocumentRefs as $removedDocumentRef) {
            $successItems[] = [
                'Ref' => $removedDocumentRef,
                'Number' => self::DOCUMENT_NUMBER,
                'Document' => self::DOCUMENT_NUMBER,
            ];
        }

        return [
            'DocumentRefs' => [
                'Errors' => $errors,
                'Success' => $successItems,
            ],
        ];
    }
}
