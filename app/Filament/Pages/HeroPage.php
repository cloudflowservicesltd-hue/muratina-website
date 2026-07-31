<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class HeroPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.hero-settings';
    protected static ?string $navigationLabel = 'Hero Section';
    protected static ?int $navigationSort = 70;

    public static function getNavigationIcon(): \BackedEnum|string|\Filament\Support\Icons\Heroicon|null
    {
        return Heroicon::OutlinedStar;
    }

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Content';
    }

    public ?array $data = [];

    public function mount(): void
    {
        // Load persisted hero settings into the form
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
            'hero.title',
            'hero.subtitle',
            'hero.image',
            'hero.button_text',
            'hero.button_url',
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
                Section::make('Hero Content')
                    ->description('Manage the hero section displayed on the homepage.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero.title')->label('Title')->required(),
                        TextInput::make('hero.subtitle')->label('Subtitle')->columnSpanFull(),
                        FileUpload::make('hero.image')
                            ->label('Hero Image')
                            ->disk('public')
                            ->directory('uploads/hero')
                            ->maxFiles(1)
                            ->uploadingMessage('Uploading...')
                            ->removedMessage('Image removed')
                            ->helpText('Upload hero image (recommended size: 1920x1080)'),
                        TextInput::make('hero.button_text')->label('Button Text'),
                        TextInput::make('hero.button_url')->label('Button URL')->helperText('Shop page link (e.g., /shop)'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $fillable = $this->getFillable();
        foreach ($fillable as $k) {
            // Handle file uploads specially - get the stored path from the temporary upload
            $value = $this->data[$k] ?? '';

            // If this is a file upload that was just stored, Filament will have a temp file reference
            // We need to retrieve it from the request if it exists
            if (request()->hasFile($k) && request()->file($k)->isValid()) {
                $file = request()->file($k);
                $path = $file->store('uploads/hero', 'public');
                $value = $path;
            }

            SiteSetting::updateOrCreate(
                ['key' => $k],
                [
                    'value' => $value,
                    'type'  => 'text',
                    'group' => $this->groupOf($k),
                ]
            );
        }

        \Illuminate\Support\Facades\Cache::flush();

        Notification::make()
            ->title('Hero settings saved.')
            ->success()
            ->send();
    }
}