<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;
    protected static ?string $modelLabel = 'Testimonial (video)';
    protected static ?int    $navigationSort  = 30;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Content';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->columnSpanFull(),

            TextInput::make('location')
                ->placeholder('e.g. Nairobi · Karen')
                ->columnSpanFull(),

            Select::make('rating')
                ->options([
                    5 => '★★★★★ (5)',
                    4 => '★★★★☆ (4)',
                    3 => '★★★☆☆ (3)',
                    2 => '★★☆☆☆ (2)',
                    1 => '★☆☆☆☆ (1)',
                ])
                ->default(5)
                ->required(),

            FileUpload::make('video')
                ->label('Video (mp4 / webm) — or paste URL below')
                ->disk('public')
                ->directory('testimonials')
                ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                ->maxSize(50 * 1024) // 50 MB
                ->helperText('Local upload. For YouTube, paste the ID or full URL in `video_url` field instead.')
                ->columnSpanFull(),

            TextInput::make('video_url')
                ->label('…or video URL / YouTube ID')
                ->placeholder('https://… or 11-char YouTube ID')
                ->columnSpanFull(),

            Textarea::make('quote')
                ->rows(3)
                ->columnSpanFull(),

            FileUpload::make('poster')
                ->label('Poster image (optional)')
                ->disk('public')
                ->directory('testimonials/posters')
                ->image()
                ->imageEditor()
                ->columnSpanFull(),

            TextInput::make('sort')
                ->numeric()
                ->default(0)
                ->helperText('Lower numbers appear first.'),

            Toggle::make('is_active')
                ->label('Show on site')
                ->default(true),
        ]);
    }

    /**
     * Route the `video_url` field into the actual `video` column.
     * Filament uploads land directly in `video`; if `video_url` is given instead,
     * we copy it over. Hidden field stores the merged final value back into `video`.
     */
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data = self::mergeVideoField($data);
        unset($data['video_url']);
        return $data;
    }
    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data = self::mergeVideoField($data);
        unset($data['video_url']);
        return $data;
    }

    protected static function mergeVideoField(array $data): array
    {
        if (!empty($data['video_url'])) {
            $data['video'] = trim((string) $data['video_url']);
        } elseif (empty($data['video'])) {
            unset($data['video']);
        }
        return $data;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('location')->color('gray'),
                TextColumn::make('rating')->numeric()->sortable(),
                ImageColumn::make('poster')
                    ->disk('public')
                    ->square()
                    ->height(40),
                TextColumn::make('video')->limit(40)->wrap(),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('sort')->numeric()->sortable(),
            ])
            ->defaultSort('sort')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTestimonials::route('/'),
        ];
    }
}
