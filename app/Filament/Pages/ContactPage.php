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

class ContactPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.contact-settings';
    protected static ?string $navigationLabel = 'Contact Page';
    protected static ?int $navigationSort = 80;

    public static function getNavigationIcon(): \BackedEnum|string|\Filament\Support\Icons\Heroicon|null
    {
        return Heroicon::OutlinedEnvelopeOpen;
    }

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Content';
    }

    public ?array $data = [];

    public function mount(): void
    {
        // Load persisted contact settings into the form
        $rows = SiteSetting::all()->keyBy('key');
        $fillable = $this->getFillable();
        foreach ($fillable as $k) {
            $this->data[$k] = $rows[$k]->value ?? '';
        }
    }

    /** Which `site_settings.key` rows this form edits. */
    protected function getFillable(): array
    {
        return [
            'contact.page_title',
            'contact.whatsapp_number',
            'contact.phone_number',
            'contact.email_address',
            'contact.delivery_hours',
            'contact.ordering_info',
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
                Section::make('Contact Page Content')
                    ->description('Manage content for the Contact page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact.page_title')->label('Page Title'),
                        TextInput::make('contact.whatsapp_number')->label('WhatsApp Number')->helperText('+2547XXXXXXXX'),
                        TextInput::make('contact.phone_number')->label('Phone Number'),
                        TextInput::make('contact.email_address')->label('Email Address')->email(),
                        TextInput::make('contact.delivery_hours')->label('Delivery Hours'),
                        Textarea::make('contact.ordering_info')->label('Ordering Information')->columnSpanFull(),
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

        \Illuminate\Support\Facades\Cache::flush();

        Notification::make()
            ->title('Contact settings saved.')
            ->success()
            ->send();
    }
}