<?php

/**
 * Description of GetStatusDocumentsResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\TrackingDocument;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class GetStatusDocumentsResponseDTO extends DTO
{
    /** @var DocumentStatusDTO[] */
    protected array $documentStatuses;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $documentStatuses = [];
        foreach ($envelope->getItems() as $documentStatusItem) {
            $documentStatuses[] = DocumentStatusDTO::fromDataItem($documentStatusItem);
        }

        return static::fromArray([
            'documentStatuses' => $documentStatuses,
        ]);
    }

    /**
     * @return DocumentStatusDTO[]
     */
    public function getDocumentStatuses(): array
    {
        return $this->documentStatuses;
    }
}
