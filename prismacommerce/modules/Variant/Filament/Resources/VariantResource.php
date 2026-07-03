<?php

namespace Modules\Variant\Filament\Resources;

use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Variant\Filament\Resources\Pages\CreateVariant;
use Modules\Variant\Filament\Resources\Pages\EditVariant;
use Modules\Variant\Filament\Resources\Pages\ListVariants;
use Modules\Variant\Models\ProductVariant;
use UnitEnum;

class VariantResource extends Resource
{
    protected static ?string $model = ProductVariant::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-square-3-stack-3d';

    protected static ?string $recordTitleAttribute = 'sku';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return 'Commerce';
    }

    public static function getNavigationLabel(): string
    {
        return 'Variants';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('product_id')->relationship('product', 'name')->searchable()->required(),
            TextInput::make('sku')->required()->maxLength(255),
            TextInput::make('position')->numeric()->default(0),
            Toggle::make('is_default'),
            Select::make('options')
                ->relationship('options', 'value')
                ->multiple()
                ->preload()
                ->searchable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')->searchable()->sortable(),
                TextColumn::make('product.name')->label('Product')->searchable(),
                TextColumn::make('options.value')->badge()->label('Options'),
                IconColumn::make('is_default')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVariants::route('/'),
            'create' => CreateVariant::route('/create'),
            'edit' => EditVariant::route('/{record}/edit'),
        ];
    }
}
