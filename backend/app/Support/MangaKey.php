<?php

namespace App\Support;

final class MangaKey
{
    public static function encode(string $slug): string
    {
        $b64 = base64_encode($slug);

        return rtrim(strtr($b64, '+/', '-_'), '=');
    }

    public static function decodeToSlug(string $key): ?string
    {
        $b64 = strtr($key, '-_', '+/');
        $pad = strlen($b64) % 4;
        if ($pad !== 0) {
            $b64 .= str_repeat('=', 4 - $pad);
        }

        $raw = base64_decode($b64, true);
        if ($raw === false) {
            return null;
        }

        $slug = trim((string) $raw);
        if ($slug === '') {
            return null;
        }

        return $slug;
    }
}

