<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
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
                    ->helperText('URL slug (e.g. "muratina-classic"). Auto-fills from name.'),

                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->default(null)
                    ->columnSpanFull(),

                TextInput::make('size')->placeholder('e.g. 750 ml'),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('currency')
                    ->required()
                    ->default('KSh'),
                TextInput::make('tagline')->placeholder('Short one-liner'),

                Textarea::make('description')
                    ->rows(6)
                    ->columnSpanFull(),

                TextInput::make('abv')->placeholder('e.g. 5% ABV'),
                TextInput::make('badge')->placeholder('Best Seller / Premium / Limited'),
                Select::make('stock')
                    ->options([
                        'In Stock'        => 'In Stock',
                        'Pre-order'       => 'Pre-order',
                        'Out of Stock'    => 'Out of Stock',
                    ])
                    ->default('In Stock')
                    ->required(),

                FileUpload::make('image')
                    ->label('Product Image')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('products')
                    ->maxSize(4096)
                    ->helperText('JPEG / PNG / WEBP up to 4 MB. Crop & resize in the editor.')
                    ->columnSpanFull(),

                Toggle::make('is_featured')
                    ->label('Show on homepage (featured)')
                    ->default(true)
                    ->inline(false),

                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),
            ]);
    }
}
