<?php

namespace App\Filament\Resources\ProductSuppliers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ProductSupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->required(),
                Select::make('supplier_id')
                    ->label('Supplier')
                    ->relationship('supplier', 'name')
                    ->searchable()
                    ->required(),
            ]);
    }
}
