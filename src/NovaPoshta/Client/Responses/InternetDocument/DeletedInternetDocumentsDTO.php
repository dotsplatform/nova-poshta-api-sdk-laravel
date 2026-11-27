<?php

/**
 * Description of DeletedInternetDocumentsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Responses\InternetDocument;

use Dots\Data\DTO;
use Dots\NovaPoshta\Client\Entities\NovaPoshtaEnvelope;

class DeletedInternetDocumentsDTO extends DTO
{
    /** @var string[] */
    protected array $deletedRefs;

    public static function fromEnvelope(NovaPoshtaEnvelope $envelope): static
    {
        $deletedRefs = [];
        foreach ($envelope->getItems() as $deletedItem) {
            $deletedRef = $deletedItem->findString('Ref');
            if ($deletedRef === null) {
                continue;
            }

            $deletedRefs[] = $deletedRef;
        }

        return static::fromArray([
            'deletedRefs' => $deletedRefs,
        ]);
    }

    /**
     * @return string[]
     */
    public function getDeletedRefs(): array
    {
        return $this->deletedRefs;
    }
}
