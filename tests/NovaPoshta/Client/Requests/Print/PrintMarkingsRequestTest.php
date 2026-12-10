<?php

/**
 * Description of PrintMarkingsRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\Print;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaPrintForm;
use Dots\NovaPoshta\Client\Requests\Print\PrintMarkingsRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Tests\TestCase;

class PrintMarkingsRequestTest extends TestCase
{
    public function testPrintMarkingsExpectsEightyFiveByEightyFivePath(): void
    {
        NovaPoshtaResponseMocker::mockPrintMarkings();

        $this->buildPrintConnector()->printMarkings(['20450123456789'], NovaPoshtaPrintForm::MARKING_85X85);

        $this->assertSame(
            'https://my.novaposhta.ua/orders/printMarking85x85/orders[]/20450123456789/type/pdf8/apiKey/test-nova-poshta-api-key',
            $this->getLastSentUrl(),
        );
    }

    public function testPrintMarkingsExpectsZebraHundredByHundredPath(): void
    {
        NovaPoshtaResponseMocker::mockPrintMarkings();

        $printedFile = $this->buildPrintConnector()->printMarkings(
            ['20450123456789', '20450123456790'],
            NovaPoshtaPrintForm::MARKING_100X100_ZEBRA,
        );

        $this->assertSame(
            'https://my.novaposhta.ua/orders/printMarking100x100/orders[]/20450123456789,20450123456790/type/pdf/zebra/zebra/apiKey/test-nova-poshta-api-key',
            $this->getLastSentUrl(),
        );
        $this->assertSame('application/pdf', $printedFile->getContentType());
    }

    public function testConstructExpectsExceptionForWaybillForm(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PrintMarkingsRequest(['20450123456789'], NovaPoshtaPrintForm::WAYBILL_A4, 'test-nova-poshta-api-key');
    }

    public function testConstructExpectsExceptionForEmptyDocumentNumbers(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PrintMarkingsRequest([], NovaPoshtaPrintForm::MARKING_85X85, 'test-nova-poshta-api-key');
    }
}
