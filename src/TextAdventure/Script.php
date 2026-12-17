<?php

/**
 * Script
 *
 * Renders {{reference}} and {{reference.property}} templates.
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

namespace Knot\TextAdventure;

final class Script {
    /**
     * Replace references with values from the context.
     *
     * A bare reference uses the first of `title` or `name`. Unknown references stay visible as `[?ref]`.
     *
     * @param string                              $template Script text.
     * @param array<string, array<string, mixed>> $context  Referenceable things by name (self, this, target, items).
     *
     * @return string
     */
    public static function render(string $template, array $context = []): string {
        return preg_replace_callback(
            '/\{\{\s*([\w-]+)(?:\.([\w-]+))?\s*\}\}/',
            static function (array $m) use ($context): string {
                $ref  = $m[1];
                $prop = $m[2] ?? null;
                $item = $context[$ref] ?? null;

                if ($item === null) {
                    return "[?$ref]";
                }

                $value = $prop === null ? ($item['title'] ?? $item['name'] ?? null) : ($item[$prop] ?? null);

                return is_scalar($value) ? (string)$value : '[?' . $ref . ($prop === null ? '' : ".$prop") . ']';
            },
            $template,
        ) ?? $template;
    }
}
