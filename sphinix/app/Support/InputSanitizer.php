<?php

namespace App\Support;

use Illuminate\Support\Str;

final class InputSanitizer
{
    /**
     * Escape SQL LIKE wildcard characters so user search queries cannot broaden matches.
     */
    public static function escapeLike(string $term): string
    {
        return addcslashes($term, '\\%_');
    }

    /**
     * Neutralize spreadsheet formula triggers in exported CSV cells (CWE-1236).
     */
    public static function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        $trimmed = ltrim($str);

        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$str;
        }

        return $str;
    }

    /**
     * Allow only HTTP(S) URLs cleanly validated and capped in length for referer logging.
     */
    public static function safeReferer(?string $referer): ?string
    {
        if (! $referer) {
            return null;
        }

        $candidate = Str::limit(trim($referer), 500, '');
        if (! self::isSafeHttpUrl($candidate)) {
            return null;
        }

        return $candidate;
    }

    /**
     * Verify a URL string uses http:// or https:// without executable schemes.
     */
    public static function isSafeHttpUrl(?string $url): bool
    {
        if (! $url) {
            return false;
        }

        $trimmed = trim($url);
        if (! filter_var($trimmed, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
