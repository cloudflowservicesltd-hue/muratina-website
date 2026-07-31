<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Single key-value store for brand/contact/SEO/social strings.
 * Defaults fall back to config('muratina.*') when a key has not been overridden.
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group'];

    public static function get(string $key, ?string $default = null): ?string
    {
        $row = Cache::rememberForever("site_setting.{$key}", function () use ($key) {
            return static::where('key', $key)->first();
        });
        if ($row && $row->value !== null && $row->value !== '') {
            return $row->value;
        }
        return $default;
    }

    /**
     * Get all settings as a grouped key=>value array.
     */
    public static function allGrouped(): array
    {
        $rows = static::all();
        $out  = [];
        foreach ($rows as $r) {
            $out[$r->group][$r->key] = $r->value;
        }
        return $out;
    }
}
