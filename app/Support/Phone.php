<?php

namespace App\Support;

/**
 * Puts phone numbers in one standard form so the same number always matches.
 *
 *   "03 123 456"       -> +9613123456   (local Lebanese number: leading 0 dropped, +961 added)
 *   "71-123-456"       -> +96171123456
 *   "+961 3 123 456"   -> +9613123456
 *   "00961 3 123456"   -> +9613123456
 *   "+33 6 12 34 56 78"-> +33612345678  (other countries keep their code)
 */
class Phone
{
    public const DEFAULT_COUNTRY_CODE = '961'; // Lebanon

    /** Standard form, or null if it is not a valid phone number. */
    public static function normalize(?string $raw): ?string
    {
        $phone = preg_replace('/[\s\-.()\/]/', '', (string) $raw);

        if ($phone === '') {
            return null;
        }
        if (str_starts_with($phone, '00')) {
            $phone = '+'.substr($phone, 2);
        }
        if (! str_starts_with($phone, '+')) {
            $phone = '+'.self::DEFAULT_COUNTRY_CODE.ltrim($phone, '0');
        }

        return preg_match('/^\+[1-9]\d{6,14}$/', $phone) ? $phone : null;
    }
}
