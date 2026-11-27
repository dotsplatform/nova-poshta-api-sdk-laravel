<?php

/**
 * Description of NovaPoshtaEnvelopeTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Entities;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;
use GuzzleHttp\Psr7\HttpFactory;
use Psr\Http\Message\RequestInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Response;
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

    private function makeResponse(array|string $body): Response
    {
        $httpFactory = new HttpFactory();
        $psrResponse = MockResponse::make($body, 200)->createPsrResponse($httpFactory, $httpFactory);

        return Response::fromPsrResponse(
            $psrResponse,
            $this->createStub(PendingRequest::class),
            $this->createStub(RequestInterface::class),
        );
    }
}
