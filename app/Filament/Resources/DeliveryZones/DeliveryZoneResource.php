<?php

namespace App\Filament\Resources\DeliveryZones;

use App\Filament\Resources\DeliveryZones\Pages\ManageDeliveryZones;
use App\Models\DeliveryZone;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DeliveryZoneResource extends Resource
{
    protected static ?string $model = DeliveryZone::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->helperText('e.g. zone_a')
                    ->maxLength(191),

                TextInput::make('name')
                    ->required()
                    ->placeholder('e.g. Zone A — Central Nairobi')
                    ->columnSpanFull(),

                TextInput::make('fee')
                    ->required()
                    ->placeholder('e.g. KSh 200'),

                TextInput::make('free_at')
                    ->placeholder('e.g. KSh 3,000'),

                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->helperText('Areas belong to this zone — manage them under Delivery Areas.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->badge()->searchable(),
                TextColumn::make('name')->searchable()->wrap(),
                TextColumn::make('fee'),
                TextColumn::make('free_at'),
                TextColumn::make('areas_count')
                    ->counts('areas')
                    ->label('Areas'),
                TextColumn::make('sort')->numeric()->sortable(),
            ])
            ->defaultSort('sort')
            ->filters([])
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
            'index' => ManageDeliveryZones::route('/'),
        ];
    }
}
