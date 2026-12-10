<?php

/**
 * Description of NovaPoshtaEnvelope.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

use JsonException;
use Saloon\Http\Response;

class NovaPoshtaEnvelope
{
    private const string UNKNOWN_ERROR_MESSAGE = 'Unknown Nova Poshta API error';

    private const string MESSAGES_SEPARATOR = '; ';

    /**
     * @param  array<int|string, mixed>  $data
     * @param  array<int, array<int|string, mixed>>  $dataItems
     * @param  array<int|string, string>  $errorMessages
     * @param  string[]  $errors
     * @param  string[]  $errorCodes
     * @param  string[]  $warnings
     * @param  string[]  $warningCodes
     */
    private function __construct(
        private readonly bool $success,
        private readonly array $data,
        private readonly array $dataItems,
        private readonly int $totalCount,
        private readonly array $errorMessages,
        private readonly array $errors,
        private readonly array $errorCodes,
        private readonly array $warnings,
        private readonly array $warningCodes,
    ) {
    }

    public static function fromResponse(Response $response): self
    {
        $envelope = NovaPoshtaDataItem::fromArray(self::decodeResponse($response));
        $info = NovaPoshtaDataItem::fromArray($envelope->getArray('info'));

        $errorMessages = self::normalizeKeyedMessages($envelope->getArray('errors'));

        return new self(
            $envelope->getBool('success'),
            $envelope->getArray('data'),
            self::normalizeDataItems($envelope->getArray('data')),
            $info->getInt('totalCount'),
            $errorMessages,
            array_values($errorMessages),
            self::normalizeMessages($envelope->getArray('errorCodes')),
            self::normalizeMessages($envelope->getArray('warnings')),
            self::normalizeMessages($envelope->getArray('warningCodes')),
        );
    }

    public static function fromError(string $errorCode, string $errorMessage): self
    {
        return new self(
            false,
            [],
            [],
            0,
            [$errorMessage],
            [$errorMessage],
            [$errorCode],
            [],
            [],
        );
    }

    /**
     * A gateway error page (HTML) is not JSON, it is treated as an empty
     * unsuccessful envelope.
     *
     * @return array<int|string, mixed>
     */
    private static function decodeResponse(Response $response): array
    {
        try {
            return $response->json();
        } catch (JsonException) {
            return [];
        }
    }

    /**
     * @return array<int, array<int|string, mixed>>
     */
    private static function normalizeDataItems(array $dataItems): array
    {
        return array_values(array_filter($dataItems, 'is_array'));
    }

    /**
     * Nova Poshta returns messages either as a list or as an object keyed by
     * the item they belong to, e.g. {"ID_20400048799000": "..."} or
     * {"<document ref>": "Document is register 105-...", "0": "No document changed DeletionMark"}.
     *
     * @return string[]
     */
    private static function normalizeMessages(array $messages): array
    {
        return array_values(self::normalizeKeyedMessages($messages));
    }

    /**
     * @return array<int|string, string>
     */
    private static function normalizeKeyedMessages(array $messages): array
    {
        $normalizedMessages = [];
        foreach ($messages as $messageKey => $message) {
            if (! is_scalar($message)) {
                continue;
            }

            $normalizedMessages[$messageKey] = (string) $message;
        }

        return $normalizedMessages;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * The "data" value as Nova Poshta sent it: a list of items for most methods, an object for
     * ScanSheet.removeDocuments / deleteScanSheet ({"DocumentRefs": {...}} / {"ScanSheetRefs": {...}}).
     *
     * @return array<int|string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @return array<int, array<int|string, mixed>>
     */
    public function getDataItems(): array
    {
        return $this->dataItems;
    }

    /**
     * @return array<int, NovaPoshtaDataItem>
     */
    public function getItems(): array
    {
        $items = [];
        foreach ($this->dataItems as $dataItem) {
            $items[] = NovaPoshtaDataItem::fromArray($dataItem);
        }

        return $items;
    }

    public function getFirstItem(): NovaPoshtaDataItem
    {
        return NovaPoshtaDataItem::fromArray($this->dataItems[0] ?? []);
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return string[]
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * The error messages with the keys Nova Poshta sent them under: list indexes, or the document ref the
     * message belongs to.
     *
     * @return array<int|string, string>
     */
    public function getErrorMessages(): array
    {
        return $this->errorMessages;
    }

    /**
     * @return string[]
     */
    public function getErrorCodes(): array
    {
        return $this->errorCodes;
    }

    /**
     * @return string[]
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }

    /**
     * @return string[]
     */
    public function getWarningCodes(): array
    {
        return $this->warningCodes;
    }

    public function getErrorMessage(): string
    {
        if (empty($this->errors)) {
            return self::UNKNOWN_ERROR_MESSAGE;
        }

        return implode(self::MESSAGES_SEPARATOR, $this->errors);
    }
}
