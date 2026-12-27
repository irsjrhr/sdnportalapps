<?php

declare(strict_types=1);

namespace App\Support\DateTime;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Helper terpusat untuk standarisasi tanggal, waktu, timezone (WIB/WITA/WIT),
 * dan format tampilan Carbon di seluruh fitur, modul, dan aplikasi SDN Portal Apps.
 */
class AppDateTime
{
    public const DEFAULT_TIMEZONE = 'Asia/Jakarta';

    /**
     * Mengembalikan timezone default aplikasi dari config/app.php (default Asia/Jakarta).
     */
    public static function defaultTimezone(): string
    {
        $tz = (string) config('app.timezone', self::DEFAULT_TIMEZONE);

        return $tz !== '' ? $tz : self::DEFAULT_TIMEZONE;
    }

    /**
     * Mengembalikan objek CarbonImmutable waktu saat ini pada timezone yang diminta.
     */
    public static function now(?string $timezone = null): CarbonImmutable
    {
        return CarbonImmutable::now(self::normalizeTimezone($timezone));
    }

    /**
     * Mengembalikan tanggal hari ini dalam format ISO (YYYY-MM-DD).
     */
    public static function today(?string $timezone = null): string
    {
        return self::now($timezone)->toDateString();
    }

    /**
     * Mengonversi nilai tanggal/Carbon ke CarbonImmutable pada timezone target.
     */
    public static function parse(mixed $value, ?string $timezone = null): ?CarbonImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        $tz = self::normalizeTimezone($timezone);

        if ($value instanceof CarbonInterface) {
            return CarbonImmutable::instance($value)->setTimezone($tz);
        }

        return CarbonImmutable::parse((string) $value)->setTimezone($tz);
    }

    /**
     * Format tanggal ringkas lokal Indonesia (contoh: "28 Des 2026").
     */
    public static function formatDate(mixed $value, ?string $timezone = null, string $fallback = '-'): string
    {
        $dt = self::parse($value, $timezone);

        return $dt ? $dt->translatedFormat('d M Y') : $fallback;
    }

    /**
     * Format tanggal & jam lokal Indonesia (contoh: "28 Des 2026 00:15").
     */
    public static function formatDateTime(mixed $value, ?string $timezone = null, string $fallback = '-'): string
    {
        $dt = self::parse($value, $timezone);

        return $dt ? $dt->translatedFormat('d M Y H:i') : $fallback;
    }

    /**
     * Format jam beserta label zona waktu Indonesia (contoh: "00:15 WIB" / "WITA" / "WIT").
     */
    public static function formatTimeWithZone(mixed $value, ?string $timezone = null, string $fallback = '-'): string
    {
        $tz = self::normalizeTimezone($timezone);
        $dt = self::parse($value, $tz);

        return $dt ? $dt->format('H:i') . ' ' . self::zoneLabel($tz) : $fallback;
    }

    /**
     * Label singkat zona waktu Indonesia berdasarkan identifier IANA.
     */
    public static function zoneLabel(?string $timezone = null): string
    {
        return match (self::normalizeTimezone($timezone)) {
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => 'WIB',
        };
    }

    /**
     * Normalisasi timezone (fallback ke defaultTimezone() jika kosong).
     */
    public static function normalizeTimezone(?string $timezone = null): string
    {
        $tz = trim((string) ($timezone ?? ''));

        return $tz !== '' ? $tz : self::defaultTimezone();
    }
}
