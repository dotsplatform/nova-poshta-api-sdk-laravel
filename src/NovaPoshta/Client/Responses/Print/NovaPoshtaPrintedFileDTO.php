<?php

/**
 * Description of NovaPoshtaPrintedFileDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\Print;

use Dots\Data\DTO;
use Saloon\Http\Response;

class NovaPoshtaPrintedFileDTO extends DTO
{
    private const string CONTENT_TYPE_HEADER = 'Content-Type';

    protected string $contents;

    protected string $contentType;

    public static function fromResponse(Response $response): static
    {
        return static::fromArray([
            'contents' => $response->body(),
            'contentType' => $response->getPsrResponse()->getHeaderLine(self::CONTENT_TYPE_HEADER),
        ]);
    }

    public function getContents(): string
    {
        return $this->contents;
    }

    public function getContentType(): string
    {
        return $this->contentType;
    }
}
