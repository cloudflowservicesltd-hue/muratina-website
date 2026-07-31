<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Str;

/**
 * Helpers that read from the site_settings table, falling back to
 * config('muratina.*'). This means the public site keeps working before
 * the admin fills any rows in, then becomes fully DB-driven after seeding.
 */
class SiteSettings
{
    /** Brand strings. */
    public static function brand(): array
    {
        return [
            'name'        => SiteSetting::get('brand.name',        config('muratina.brand.name')),
            'tagline'     => SiteSetting::get('brand.tagline',     config('muratina.brand.tagline')),
            'short'       => SiteSetting::get('brand.short',       config('muratina.brand.short')),
            'established' => SiteSetting::get('brand.established', config('muratina.brand.established')),
        ];
    }

    /** Contact strings. */
    public static function contact(): array
    {
        return [
            'whatsapp'         => SiteSetting::get('contact.whatsapp',         config('muratina.contact.whatsapp')),
            'whatsapp_display' => SiteSetting::get('contact.whatsapp_display', config('muratina.contact.whatsapp_display')),
            'phone'            => SiteSetting::get('contact.phone',            config('muratina.contact.phone')),
            'email'            => SiteSetting::get('contact.email',            config('muratina.contact.email')),
            'address'          => SiteSetting::get('contact.address',          config('muratina.contact.address')),
        ];
    }

    /** Hours / schedule. */
    public static function hours(): array
    {
        return [
            'orders'   => self::block('hours.orders'),
            'delivery' => self::block('hours.delivery'),
            'cutoff'   => self::block('hours.cutoff'),
        ];
    }

    protected static function block(string $prefix): array
    {
        $cfg = config('muratina.hours.' . Str::after($prefix, 'hours.'));
        return [
            'days'        => SiteSetting::get("{$prefix}.days",       $cfg['days'] ?? ''),
            'hours'       => SiteSetting::get("{$prefix}.hours",      $cfg['hours'] ?? ''),
            'description' => SiteSetting::get("{$prefix}.description", $cfg['description'] ?? ''),
            'day'         => SiteSetting::get("{$prefix}.day",        $cfg['day'] ?? ''),
            'time'        => SiteSetting::get("{$prefix}.time",       $cfg['time'] ?? ''),
            'note'        => SiteSetting::get("{$prefix}.note",       $cfg['note'] ?? ''),
        ];
    }

    /** Social URLs. */
    public static function social(): array
    {
        return [
            'instagram' => SiteSetting::get('social.instagram', config('muratina.social.instagram')),
            'facebook'  => SiteSetting::get('social.facebook',  config('muratina.social.facebook')),
            'tiktok'    => SiteSetting::get('social.tiktok',    config('muratina.social.tiktok')),
        ];
    }

    /** WhatsApp wa.me URL building. */
    public static function whatsappLink(string $message = "Hi, I'd like to place a muratina order."): string
    {
        $wa = preg_replace('/[^0-9]/', '', self::contact()['whatsapp']);
        return "https://wa.me/{$wa}?text=" . urlencode($message);
    }
}
