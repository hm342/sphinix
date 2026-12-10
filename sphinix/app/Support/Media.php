<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class Media
{
    /**
     * Resolve a stored media path or public asset path to a safe browser URL.
     */
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        $candidate = $path ?: $fallback;
        if (! $candidate) {
            return null;
        }

        if (Str::startsWith(strtolower($candidate), ['http://', 'https://'])) {
            return InputSanitizer::isSafeHttpUrl($candidate) ? $candidate : null;
        }

        if (Str::startsWith(strtolower($candidate), ['javascript:', 'vbscript:', 'data:text/html'])) {
            return null;
        }

        if (str_contains($candidate, '..')) {
            return null;
        }

        $normalized = ltrim($candidate, '/');

        if (Str::startsWith($normalized, 'images/') || file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        return asset('storage/'.$normalized);
    }

    /**
     * Strip active scripting, dangerous elements, event handlers, and executable URI schemes from uploaded SVGs.
     */
    public static function sanitizeSvg(string $raw): string
    {
        $clean = preg_replace('/<\?(?:php|=).*?\?>/is', '', $raw) ?? $raw;
        $dangerousTags = 'script|foreignObject|iframe|object|embed|applet|meta|link|base|handler|listener|animateMotion|set';
        $clean = preg_replace('/<('.$dangerousTags.')\b[^>]*>.*?<\/\1\s*>/is', '', $clean) ?? $clean;
        $clean = preg_replace('/<('.$dangerousTags.')\b[^>]*\/?>/is', '', $clean) ?? $clean;
        $clean = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $clean) ?? $clean;
        $clean = preg_replace('/(?:javascript|vbscript|data\s*:\s*text\/html|data\s*:\s*image\/svg\+xml)\s*:/is', 'blocked:', $clean) ?? $clean;

        return trim($clean);
    }

    /**
     * Store an uploaded image/logo on the public disk (sanitizing SVG uploads).
     */
    public static function storeUploaded(UploadedFile $file, string $directory): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');

        if ($ext === 'svg') {
            $raw = file_get_contents($file->getRealPath()) ?: '';
            $sanitized = self::sanitizeSvg($raw);

            $relativePath = trim($directory, '/').'/'.Str::ulid().'.svg';
            Storage::disk('public')->put($relativePath, $sanitized);

            return $relativePath;
        }

        return $file->store(trim($directory, '/'), 'public');
    }

    /**
     * Delete a previously uploaded file from the public disk (never deletes bundled public/images assets or escapes root).
     */
    public static function deleteIfStored(?string $path): void
    {
        if (! $path || str_contains($path, '..')) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (Str::startsWith(strtolower($normalized), ['http://', 'https://', 'images/'])) {
            return;
        }

        Storage::disk('public')->delete($normalized);
    }
}
