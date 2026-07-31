<?php

namespace App\Filament\Resources\BlogPosts;

use App\Filament\Resources\BlogPosts\Pages\ManageBlogPosts;
use App\Models\BlogPost;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        if (!$get('slug')) {
                            $set('slug', Str::slug((string) $state));
                        }
                    })
                    ->columnSpanFull(),

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Auto-fills from title.'),

                Select::make('category')
                    ->options([
                        'Heritage' => 'Heritage',
                        'Ordering' => 'Ordering',
                        'Culture'  => 'Culture',
                        'Recipes'  => 'Recipes',
                        'Health'   => 'Health',
                    ])
                    ->default('Heritage')
                    ->required(),

                Textarea::make('excerpt')
                    ->rows(2)
                    ->helperText('Short summary — shows on the blog list.')
                    ->columnSpanFull(),

                RichEditor::make('body')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('reading_time')
                    ->required()
                    ->numeric()
                    ->suffix('min')
                    ->default(5),

                FileUpload::make('image')
                    ->label('Cover image')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('blog')
                    ->maxSize(4096)
                    ->columnSpanFull(),

                DateTimePicker::make('published_at')
                    ->label('Publish at')
                    ->native(false)
                    ->default(now()),

                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->height(48),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(60),
                TextColumn::make('category')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->dateTime('M d, Y')
                    ->sortable(),
                TextColumn::make('reading_time')
                    ->suffix(' min')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBlogPosts::route('/'),
        ];
    }
}
