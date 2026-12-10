<?php

/**
 * Description of NovaPoshtaEnvelopeTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Entities;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use Tests\TestCase;

class NovaPoshtaEnvelopeTest extends TestCase
{
    public function testFromResponseExpectsMessagesKeyedByItemToBeFlattened(): void
    {
        $envelope = NovaPoshtaEnvelope::fromResponse($this->makeResponse([
            'success' => false,
            'data' => [],
            'errors' => ['ID_20400048799000' => 'Please enter a valid phone'],
            'errorCodes' => ['20000900746'],
            'warnings' => [],
            'warningCodes' => [],
        ]));

        $this->assertFalse($envelope->isSuccess());
        $this->assertSame(['Please enter a valid phone'], $envelope->getErrors());
        $this->assertSame(['20000900746'], $envelope->getErrorCodes());
        $this->assertSame('Please enter a valid phone', $envelope->getErrorMessage());
    }

    public function testFromResponseExpectsErrorMessagesKeyedByDocumentRef(): void
    {
        $envelope = NovaPoshtaEnvelope::fromResponse($this->makeResponse([
            'success' => false,
            'data' => [],
            'errors' => [
                '5c3e6b7a-cb11-11ee-a60f-48df37b921db' => 'Document is register 105-83106340',
                '0' => 'No document changed DeletionMark',
            ],
            'errorCodes' => ['20000201173'],
        ]));

        $this->assertSame([
            '5c3e6b7a-cb11-11ee-a60f-48df37b921db' => 'Document is register 105-83106340',
            0 => 'No document changed DeletionMark',
        ], $envelope->getErrorMessages());
        $this->assertSame([
            'Document is register 105-83106340',
            'No document changed DeletionMark',
        ], $envelope->getErrors());
        $this->assertSame(
            'Document is register 105-83106340; No document changed DeletionMark',
            $envelope->getErrorMessage(),
        );
    }

    public function testFromResponseExpectsDataObjectKeptAsSent(): void
    {
        $envelope = NovaPoshtaEnvelope::fromResponse($this->makeResponse([
            'success' => true,
            'data' => ['DocumentRefs' => ['Errors' => [], 'Success' => []]],
        ]));

        $this->assertSame(['DocumentRefs' => ['Errors' => [], 'Success' => []]], $envelope->getData());
    }

    public function testFromErrorExpectsUnsuccessfulEnvelopeWithCodeAndMessage(): void
    {
        $envelope = NovaPoshtaEnvelope::fromError('print_failed', 'Not a PDF');

        $this->assertFalse($envelope->isSuccess());
        $this->assertSame(['print_failed'], $envelope->getErrorCodes());
        $this->assertSame('Not a PDF', $envelope->getErrorMessage());
        $this->assertSame([], $envelope->getDataItems());
    }

    public function testFromResponseExpectsTotalCountAndItems(): void
    {
        $envelope = NovaPoshtaEnvelope::fromResponse($this->makeResponse([
            'success' => true,
            'data' => [['Ref' => 'first'], ['Ref' => 'second']],
            'info' => ['totalCount' => 7430],
        ]));

        $this->assertTrue($envelope->isSuccess());
        $this->assertSame(7430, $envelope->getTotalCount());
        $this->assertCount(2, $envelope->getItems());
        $this->assertSame('first', $envelope->getFirstItem()->getString('Ref'));
    }

    public function testFromResponseExpectsUnsuccessfulEmptyEnvelopeForNonJsonBody(): void
    {
        $envelope = NovaPoshtaEnvelope::fromResponse($this->makeResponse('<html>Bad Gateway</html>'));

        $this->assertFalse($envelope->isSuccess());
        $this->assertSame([], $envelope->getItems());
        $this->assertSame('Unknown Nova Poshta API error', $envelope->getErrorMessage());
    }
}
