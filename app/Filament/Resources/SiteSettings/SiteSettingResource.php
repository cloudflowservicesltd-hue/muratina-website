<?php

namespace App\Filament\Resources\SiteSettings;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Resources\Resource;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
    protected static string|BackedEnum|null $navigationIcon = null;
    public static function shouldRegisterNavigation(): bool { return false; }
}
