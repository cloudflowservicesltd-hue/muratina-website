<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.site-settings';
    protected static ?string $navigationLabel = 'Site Settings';
    protected static ?int $navigationSort = 90;

    public static function getNavigationIcon(): \BackedEnum|string|\Filament\Support\Icons\Heroicon|null
    {
        return Heroicon::OutlinedCog6Tooth;
    }
    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Settings';
    }

    public ?array $data = [];

    public function mount(): void
    {
        // Load persisted settings into the form
        $rows = SiteSetting::all()->keyBy('key');
        $fillable = $this->getFillable();
        foreach ($fillable as $k) {
            $this->data[$k] = $rows[$k]->value ?? ''; // '' so admin knows it's empty
        }
    }

    /** Which `site_settings.key` rows this form edits. */
    protected function getFillable(): array
    {
        return [
            'brand.name', 'brand.tagline', 'brand.short', 'brand.established',
            'contact.whatsapp', 'contact.whatsapp_display', 'contact.phone', 'contact.email', 'contact.address',
            'hours.orders.days', 'hours.orders.hours', 'hours.orders.description',
            'hours.delivery.days', 'hours.delivery.description',
            'hours.cutoff.day', 'hours.cutoff.time', 'hours.cutoff.note',
            'social.instagram', 'social.facebook', 'social.tiktok',
        ];
    }

    protected function groupOf(string $key): string
    {
        return explode('.', $key)[0];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Brand')
                    ->description('Name, tagline, and short label used across the site.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('brand.name')->label('Full name')->required(),
                        TextInput::make('brand.short')->label('Short label (used in logo)')->required(),
                        TextInput::make('brand.tagline')->label('Tagline')->columnSpanFull(),
                        TextInput::make('brand.established')->label('Established line (e.g. Est. 2024)'),
                    ]),

                Section::make('Contact')
                    ->description('WhatsApp, phone, email, address used in header / footer / contact page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact.whatsapp')->label('WhatsApp number')
                            ->helperText('Format: +2547XXXXXXXX or 254700000000')->required(),
                        TextInput::make('contact.whatsapp_display')->label('WhatsApp display (e.g. +254 700 000 000)'),
                        TextInput::make('contact.phone')->label('Phone'),
                        TextInput::make('contact.email')->label('Email')->email(),
                        TextInput::make('contact.address')->label('Address / Location')->columnSpanFull(),
                    ]),

                Section::make('Hours / Schedule')
                    ->description('When you take orders and when you deliver.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hours.orders.days')->label('Order days'),
                        TextInput::make('hours.orders.hours')->label('Order hours'),
                        Textarea::make('hours.orders.description')->label('Order description')->columnSpanFull(),
                        TextInput::make('hours.delivery.days')->label('Delivery days'),
                        Textarea::make('hours.delivery.description')->label('Delivery description')->columnSpanFull(),
                        TextInput::make('hours.cutoff.day')->label('Cutoff day'),
                        TextInput::make('hours.cutoff.time')->label('Cutoff time'),
                        Textarea::make('hours.cutoff.note')->label('Cutoff note')->columnSpanFull(),
                    ]),

                Section::make('Social')
                    ->description('Social URLs shown in footer.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('social.instagram')->label('Instagram URL')->url(),
                        TextInput::make('social.facebook')->label('Facebook URL')->url(),
                        TextInput::make('social.tiktok')->label('TikTok URL')->url(),
                    ]),
            ]);
    }

    public function save(): void
    {
        $fillable = $this->getFillable();
        foreach ($fillable as $k) {
            SiteSetting::updateOrCreate(
                ['key' => $k],
                [
                    'value' => $this->data[$k] ?? '',
                    'type'  => 'text',
                    'group' => $this->groupOf($k),
                ]
            );
        }

        // bust site_settings cache
        \Illuminate\Support\Facades\Cache::flush();

        Notification::make()
            ->title('Site settings saved.')
            ->success()
            ->send();
    }
}
