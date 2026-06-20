<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class OrdersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->label('Product ID')
                    ->required(),
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->label('Customer ID')
                    ->required(),
                TextInput::make('units')->label('Units')->required(),
                TextInput::make('unit_price')->label('Unit Price')->required(),
            ]);
    }
}
