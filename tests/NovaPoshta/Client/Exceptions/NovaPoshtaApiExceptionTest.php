<?php

/**
 * Description of NovaPoshtaApiExceptionTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\NovaPoshta\Client\Exceptions;

use Dots\NovaPoshta\Client\Entities\NovaPoshtaErrorCode;
use Dots\NovaPoshta\Client\Exceptions\NovaPoshtaApiException;
use Dots\NovaPoshta\Client\Requests\InternetDocument\DeleteInternetDocumentRequest;
use Dots\NovaPoshta\Mock\NovaPoshtaResponseMocker;
use Tests\TestCase;

class NovaPoshtaApiExceptionTest extends TestCase
{
    public function testGetErrorMessagesExpectsMessagesKeyedByDocumentRef(): void
    {
        NovaPoshtaResponseMocker::mockError(DeleteInternetDocumentRequest::class, ['20000201173'], [
            '5c3e6b7a-cb11-11ee-a60f-48df37b921db' => 'Document already deleted 20450123456789',
            '0' => 'No document changed DeletionMark',
        ]);

        $exception = $this->catchDeleteException();

        $this->assertSame([
            '5c3e6b7a-cb11-11ee-a60f-48df37b921db' => 'Document already deleted 20450123456789',
            0 => 'No document changed DeletionMark',
        ], $exception->getErrorMessages());
        $this->assertTrue($exception->hasErrorCode(NovaPoshtaErrorCode::DELETION_REFUSED));
        $this->assertSame(
            'Document already deleted 20450123456789; No document changed DeletionMark',
            $exception->getMessage(),
        );
    }

    public function testFindErrorMessageStartingWithExpectsMatchingMessage(): void
    {
        NovaPoshtaResponseMocker::mockError(DeleteInternetDocumentRequest::class, ['20000201173'], [
            '5c3e6b7a-cb11-11ee-a60f-48df37b921db' => 'Document is register 105-83106340',
            '0' => 'No document changed DeletionMark',
        ]);

        $exception = $this->catchDeleteException();

        $this->assertSame('Document is register 105-83106340', $exception->findErrorMessageStartingWith('Document is register'));
        $this->assertNull($exception->findErrorMessageStartingWith('Document already deleted'));
    }

    public function testErrorCodeConstantsExpectSpikeValues(): void
    {
        $this->assertSame('20000200154', NovaPoshtaErrorCode::DOCUMENT_PRINTED);
        $this->assertSame('20000201481', NovaPoshtaErrorCode::SCAN_SHEET_PRINTED);
        $this->assertSame('20000201173', NovaPoshtaErrorCode::DELETION_REFUSED);
        $this->assertSame('20000200215', NovaPoshtaErrorCode::POSTOMAT_SINGLE_SEAT_REQUIRED);
        $this->assertSame('20000204044', NovaPoshtaErrorCode::DELETED_DOCUMENT_UPDATE_DENIED);
    }

    private function catchDeleteException(): NovaPoshtaApiException
    {
        try {
            $this->buildConnector()->deleteInternetDocuments(['5c3e6b7a-cb11-11ee-a60f-48df37b921db']);
        } catch (NovaPoshtaApiException $exception) {
            return $exception;
        }

        $this->fail('NovaPoshtaApiException was not thrown');
    }
}
