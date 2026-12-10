<?php

/**
 * Description of PrintScanSheetRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Print;

use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class PrintScanSheetRequestTest extends TestCase
{
    public function testPrintScanSheetExpectsScanSheetRefAndKeyInPath(): void
    {
        $pdfContents = NovaPoshtaResponseMocker::mockPrintScanSheet();

        $printedFile = $this->buildPrintConnector()->printScanSheet('8f2a1c4e-d6b3-11ee-a60f-48df37b921db');

        $this->assertSame(
            'https://my.novaposhta.ua/scanSheet/printScanSheet/refs[]/8f2a1c4e-d6b3-11ee-a60f-48df37b921db/type/pdf/apiKey/test-nova-poshta-api-key',
            $this->getLastSentUrl(),
        );
        $this->assertSame($pdfContents, $printedFile->getContents());
    }
}
