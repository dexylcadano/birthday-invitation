<?php

namespace App\Support;

final class PhilippineMobileNumber
{
    private const MOBILE_PREFIX = '(?:9[0-9]{2}|81[37]|89[0-9])';

    public const INPUT_PATTERN = '(?:0|\+63[ \-]?)'.self::MOBILE_PREFIX.'[ \-]?[0-9]{3}[ \-]?[0-9]{4}';

    public static function formatNational(?string $number): string
    {
        $number = trim($number ?? '');
        $compact = preg_replace('/[\s.()\-]+/', '', $number);

        if (preg_match('/\A(?:0|\+?63)?('.self::MOBILE_PREFIX.')([0-9]{3})([0-9]{4})\z/', $compact, $parts)) {
            return '0'.$parts[1].' '.$parts[2].' '.$parts[3];
        }

        return $number;
    }
}
