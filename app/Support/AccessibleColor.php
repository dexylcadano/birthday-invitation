<?php

namespace App\Support;

final class AccessibleColor
{
    private const DARK = '#08080a';

    private const LIGHT = '#f4f0e8';

    public static function onBackground(
        string $preferred,
        string $background,
        array $fallbacks = [],
        float $minimumRatio = 4.5,
    ): string {
        foreach ([$preferred, ...$fallbacks, self::LIGHT, '#ffffff', self::DARK] as $candidate) {
            $normalized = self::normalize($candidate);

            if ($normalized !== null && self::contrastRatio($normalized, $background) >= $minimumRatio) {
                return $normalized;
            }
        }

        return self::foregroundFor($background);
    }

    public static function foregroundFor(string $background): string
    {
        return self::contrastRatio(self::DARK, $background) >= self::contrastRatio(self::LIGHT, $background)
            ? self::DARK
            : self::LIGHT;
    }

    public static function contrastRatio(string $first, string $second): float
    {
        $lighter = max(self::luminance($first), self::luminance($second));
        $darker = min(self::luminance($first), self::luminance($second));

        return ($lighter + 0.05) / ($darker + 0.05);
    }

    private static function luminance(string $color): float
    {
        $normalized = self::normalize($color) ?? self::DARK;
        $channels = [
            hexdec(substr($normalized, 1, 2)) / 255,
            hexdec(substr($normalized, 3, 2)) / 255,
            hexdec(substr($normalized, 5, 2)) / 255,
        ];

        $channels = array_map(
            static fn (float $channel): float => $channel <= 0.04045
                ? $channel / 12.92
                : (($channel + 0.055) / 1.055) ** 2.4,
            $channels,
        );

        return (0.2126 * $channels[0]) + (0.7152 * $channels[1]) + (0.0722 * $channels[2]);
    }

    private static function normalize(string $color): ?string
    {
        $color = strtolower(trim($color));

        return preg_match('/^#[0-9a-f]{6}$/', $color) === 1 ? $color : null;
    }
}
