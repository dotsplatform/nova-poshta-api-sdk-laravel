<?php

/**
 * Description of NovaPoshtaDataItem.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\NovaPoshta\Client\Entities;

/**
 * Nova Poshta sends most scalars as strings ("1", "20.5", "0") and booleans
 * as "1"/"0", so every read converts the raw value explicitly.
 */
class NovaPoshtaDataItem
{
    private const string TRUE_FLAG = '1';

    private const string MESSAGE_TEXT_KEY = 'Error';

    /**
     * @param  array<int|string, mixed>  $values
     */
    private function __construct(
        private readonly array $values,
    ) {
    }

    /**
     * @param  array<int|string, mixed>  $values
     */
    public static function fromArray(array $values): self
    {
        return new self($values);
    }

    public function getString(string $key): string
    {
        return $this->findString($key) ?? '';
    }

    public function findString(string $key): ?string
    {
        $value = $this->values[$key] ?? null;
        if (! is_scalar($value)) {
            return null;
        }

        $stringValue = trim((string) $value);
        if ($stringValue === '') {
            return null;
        }

        return $stringValue;
    }

    public function getInt(string $key): int
    {
        return (int) $this->findString($key);
    }

    public function findFloat(string $key): ?float
    {
        $stringValue = $this->findString($key);
        if ($stringValue === null) {
            return null;
        }

        return (float) $stringValue;
    }

    public function getFloat(string $key): float
    {
        return $this->findFloat($key) ?? 0.0;
    }

    public function getBool(string $key): bool
    {
        $value = $this->values[$key] ?? null;
        if (is_bool($value)) {
            return $value;
        }

        return $this->findString($key) === self::TRUE_FLAG;
    }

    /**
     * @return array<int|string, mixed>
     */
    public function getArray(string $key): array
    {
        $value = $this->values[$key] ?? null;
        if (! is_array($value)) {
            return [];
        }

        return $value;
    }

    /**
     * Messages come either as plain strings (a list or an object keyed by the
     * document) or as objects with the text in "Error", e.g.
     * [{"Ref": "...", "Number": "...", "Error": "..."}].
     *
     * @return string[]
     */
    public function getMessages(string $key): array
    {
        $messages = [];
        foreach ($this->getArray($key) as $value) {
            $message = $this->resolveMessage($value);
            if ($message === null) {
                continue;
            }

            $messages[] = $message;
        }

        return $messages;
    }

    private function resolveMessage(mixed $value): ?string
    {
        if (is_scalar($value)) {
            return (string) $value;
        }

        if (! is_array($value)) {
            return null;
        }

        return self::fromArray($value)->findString(self::MESSAGE_TEXT_KEY);
    }

    /**
     * @return array<int, NovaPoshtaDataItem>
     */
    public function getItems(string $key): array
    {
        $items = [];
        foreach ($this->getArray($key) as $value) {
            if (! is_array($value)) {
                continue;
            }

            $items[] = self::fromArray($value);
        }

        return $items;
    }
}
