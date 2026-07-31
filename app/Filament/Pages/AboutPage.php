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

class AboutPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.about-settings';
    protected static ?string $navigationLabel = 'About Page';
    protected static ?int $navigationSort = 75;

    public static function getNavigationIcon(): \BackedEnum|string|\Filament\Support\Icons\Heroicon|null
    {
        return Heroicon::OutlinedDocumentText;
    }

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Content';
    }

    public ?array $data = [];

    public function mount(): void
    {
        // Load persisted about settings into the form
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
            'about.title',
            'about.mission',
            'about.vision',
            'about.story',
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
                Section::make('About Content')
                    ->description('Manage the content displayed on the About page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('about.title')->label('Title'),
                        TextInput::make('about.mission')->label('Mission Statement')->columnSpanFull(),
                        TextInput::make('about.vision')->label('Vision Statement')->columnSpanFull(),
                        Textarea::make('about.story')->label('Company Story')->columnSpanFull(),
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
            ->title('About settings saved.')
            ->success()
            ->send();
    }
}