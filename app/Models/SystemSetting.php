<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class SystemSetting extends Model
{
    protected $guarded = [];

    private static ?array $brandingCache = null;

    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$brandingCache = null;
    }

    public static function branding(): array
    {
        if (static::$brandingCache !== null) {
            return static::$brandingCache;
        }

        try {
            $stored = static::pluck('value', 'key')->toArray();
        } catch (Throwable) {
            $stored = [];
        }

        $logoPath = $stored['logo_path'] ?? null;
        $logoUrl = asset('assets/mess-logo.png');

        if ($logoPath) {
            $publicLogo = public_path($logoPath);
            if (is_file($publicLogo)) {
                $logoUrl = asset($logoPath) . '?v=' . filemtime($publicLogo);
            } elseif (is_file(public_path('storage/' . $logoPath))) {
                $logoUrl = asset('storage/' . $logoPath);
            }
        }

        $faviconPath = $stored['favicon_path'] ?? null;
        $faviconUrl = is_file(public_path('favicon.ico')) ? asset('favicon.ico') : $logoUrl;

        if ($faviconPath) {
            $publicFavicon = public_path($faviconPath);
            if (is_file($publicFavicon)) {
                $faviconUrl = asset($faviconPath) . '?v=' . filemtime($publicFavicon);
            } elseif (is_file(public_path('storage/' . $faviconPath))) {
                $faviconUrl = asset('storage/' . $faviconPath);
            }
        }

        return static::$brandingCache = [
            'mess_name' => $stored['mess_name'] ?? 'MessMate',
            'brand_label' => $stored['brand_label'] ?? 'HOSTEL / MESS MANAGEMENT',
            'app_version' => $stored['app_version'] ?? 'MessMate v1.0.0',
            'copyright_text' => $stored['copyright_text'] ?? ('© ' . now()->year . ' MessMate'),
            'logo_path' => $logoPath,
            'logo_url' => $logoUrl,
            'favicon_path' => $faviconPath,
            'favicon_url' => $faviconUrl,
        ];
    }
}
