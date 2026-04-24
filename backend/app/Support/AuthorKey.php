<?php

namespace App\Support;

final class AuthorKey
{
    public static function encode(string $name, ?string $account): string
    {
        $raw = $name.'|'.($account ?? '');
        $b64 = base64_encode($raw);

        return rtrim(strtr($b64, '+/', '-_'), '=');
    }

    /**
     * @return array{name:string, account:?string}|null
     */
    public static function decode(string $key): ?array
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

        [$name, $account] = array_pad(explode('|', $raw, 2), 2, '');
        $name = trim((string) $name);
        $account = trim((string) $account);

        if ($name === '') {
            return null;
        }

        return [
            'name' => $name,
            'account' => $account !== '' ? $account : null,
        ];
    }
}

