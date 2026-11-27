<?php

/**
 * Description of DeleteInternetDocumentRequestTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Requests\InternetDocument;

use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DeleteInternetDocumentRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use InvalidArgumentException;
use Tests\TestCase;

class DeleteInternetDocumentRequestTest extends TestCase
{
    public function testDeleteInternetDocumentsExpectsDocumentRefsAndDeletedRefs(): void
    {
        NovaPoshtaResponseMocker::mockDeleteInternetDocuments(['5c3e6b7a-cb11-11ee-a60f-48df37b921db']);

        $response = $this->buildConnector()->deleteInternetDocuments(['5c3e6b7a-cb11-11ee-a60f-48df37b921db']);

        $this->assertSame('InternetDocument', $this->getLastSentBody()['modelName']);
        $this->assertSame('delete', $this->getLastSentBody()['calledMethod']);
        $this->assertSame([
            'DocumentRefs' => ['5c3e6b7a-cb11-11ee-a60f-48df37b921db'],
        ], $this->getLastSentMethodProperties());
        $this->assertSame(['5c3e6b7a-cb11-11ee-a60f-48df37b921db'], $response->getDeletedRefs());
    }

    public function testDeleteInternetDocumentsExpectsExceptionWhenDocumentAlreadyHandedOver(): void
    {
        NovaPoshtaResponseMocker::mockError(
            DeleteInternetDocumentRequest::class,
            ['20000300227'],
            ['Document can not be deleted'],
        );

        $this->expectException(NovaPoshtaApiException::class);

        $this->buildConnector()->deleteInternetDocuments(['5c3e6b7a-cb11-11ee-a60f-48df37b921db']);
    }

    public function testConstructExpectsExceptionForEmptyRefs(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DeleteInternetDocumentRequest([]);
    }
}
