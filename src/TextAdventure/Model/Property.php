<?php

/**
 * Property
 *
 * A property of a type with its accepted values.
 *
 * PHP version 8.5
 *
 * @package  inane-fw
 * @category text-adventure
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Knot\TextAdventure\Model;

final readonly class Property {
    /**
     * @param list<int|string>|string|null $accepted   Allowed values, or `string` / `int`.
     * @param null|string                  $validation Regex the value must match.
     */
    public function __construct(
        public string $name,
        public string $description = '',
        public array|string|null $accepted = null,
        public ?string $validation = null,
    ) {}

    /**
     * Check a value against this property.
     *
     * @param mixed $value Value to check.
     *
     * @return null|string Problem found, or null when the value is acceptable.
     */
    public function check(mixed $value): ?string {
        if (!is_scalar($value)) {
            return "'{$this->name}' must be a single value.";
        }

        $text = (string)$value;

        if (is_array($this->accepted)) {
            $options = array_map(strval(...), $this->accepted);

            if (!in_array($text, $options, true)) {
                return "'{$this->name}' must be one of: " . implode(', ', $options) . '.';
            }
        } elseif ($this->accepted === 'int' && filter_var($value, FILTER_VALIDATE_INT) === false) {
            return "'{$this->name}' must be a whole number.";
        }

        // A broken pattern fails the check; the validator reports it separately.
        if ($this->validation !== null && @preg_match($this->validation, $text) !== 1) {
            return "'{$this->name}' is not in the expected format.";
        }

        return null;
    }
}
