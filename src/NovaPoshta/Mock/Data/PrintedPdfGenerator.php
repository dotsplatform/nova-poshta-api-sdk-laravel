<?php

/**
 * Description of PrintedPdfGenerator.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Mock\Data;

class PrintedPdfGenerator
{
    public static function generate(string $text = '20450123456789'): string
    {
        $pageStream = "BT /F1 18 Tf 72 720 Td ($text) Tj ET";

        return implode("\n", [
            '%PDF-1.4',
            '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
            '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
            '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R'
                .' /Resources << /Font << /F1 5 0 R >> >> >> endobj',
            '4 0 obj << /Length '.strlen($pageStream).' >> stream',
            $pageStream,
            'endstream endobj',
            '5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj',
            'trailer << /Root 1 0 R >>',
            '%%EOF',
        ]);
    }
}
