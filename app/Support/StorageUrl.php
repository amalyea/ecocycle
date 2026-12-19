<?php

namespace App\Support;

/**
 * Makes stored photo URLs work on any local address/port.
 *
 * Files on the local "public" disk are saved with APP_URL (e.g. http://localhost/storage/...).
 * When the site is opened on another address (e.g. http://127.0.0.1:8002) that link breaks,
 * so for our own /storage/ files the URL is rebuilt from the current request.
 * External URLs (Supabase / Cloudinary) and relative paths (e.g. /images/...) are returned unchanged.
 */
class StorageUrl
{
    public static function resolve(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $host = parse_url($value, PHP_URL_HOST);
        $path = parse_url($value, PHP_URL_PATH) ?? '';

        $localHosts = array_filter([
            'localhost',
            '127.0.0.1',
            parse_url(config('app.url'), PHP_URL_HOST),
        ]);

        $isLocalStorageFile = ($host === null || in_array($host, $localHosts, true))
            && str_starts_with($path, '/storage/');

        return $isLocalStorageFile ? asset(ltrim($path, '/')) : $value;
    }
}