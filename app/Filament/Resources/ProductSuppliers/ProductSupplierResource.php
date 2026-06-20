<?php

namespace App\Filament\Resources\ProductSuppliers;

use App\Filament\Resources\ProductSuppliers\Pages\CreateProductSupplier;
use App\Filament\Resources\ProductSuppliers\Pages\EditProductSupplier;
use App\Filament\Resources\ProductSuppliers\Pages\ListProductSuppliers;
use App\Filament\Resources\ProductSuppliers\Schemas\ProductSupplierForm;
use App\Filament\Resources\ProductSuppliers\Tables\ProductSuppliersTable;
use App\Models\ProductSupplier;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductSupplierResource extends Resource
{
    protected static ?string $model = ProductSupplier::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ProductSupplier';

    public static function form(Schema $schema): Schema
    {
        return ProductSupplierForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductSuppliersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductSuppliers::route('/'),
            'create' => CreateProductSupplier::route('/create'),
            'edit' => EditProductSupplier::route('/{record}/edit'),
        ];
    }
}
