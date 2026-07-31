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

class FooterPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.footer-settings';
    protected static ?string $navigationLabel = 'Footer Content';
    protected static ?int $navigationSort = 85;

    public static function getNavigationIcon(): \BackedEnum|string|\Filament\Support\Icons\Heroicon|null
    {
        return Heroicon::OutlinedTag;
    }

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Content';
    }

    public ?array $data = [];

    public function mount(): void
    {
        // Load persisted footer settings into the form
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
            'footer.copyright_text',
            'footer.delivery_info',
            'footer.contact_info',
            'footer.about_summary',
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
                Section::make('Footer Content')
                    ->description('Manage content displayed in the site footer.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('footer.copyright_text')->label('Copyright Text'),
                        TextInput::make('footer.delivery_info')->label('Delivery Info'),
                        TextInput::make('footer.contact_info')->label('Contact Info Summary'),
                        Textarea::make('footer.about_summary')->label('About Summary (for footer)')->columnSpanFull(),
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
            ->title('Footer settings saved.')
            ->success()
            ->send();
    }
}