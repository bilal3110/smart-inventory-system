<?php

namespace App\Filament\Resources\Purchases\Schemas;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

class PurchasesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->label('Product ID')
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => $set('supplier_id', null)),
                Select::make('supplier_id')
                    ->relationship(
                        'supplier',
                        'name',
                        function (Builder $query, Get $get) {
                            return $query->when(
                                filled($get('product_id')),
                                function (Builder $query) use ($get) {
                                    $query->whereExists(function ($subQuery) use ($get) {
                                        $subQuery->selectRaw('1')
                                            ->from('product_supplier')
                                            ->whereColumn('product_supplier.supplier_id', 'suppliers.id')
                                            ->where('product_supplier.product_id', $get('product_id'));
                                    });
                                }
                            );
                        }
                    )
                    ->label('Supplier ID')
                    ->disabled(fn (Get $get) => blank($get('product_id')))
                    ->required(),
                TextInput::make('total_weight_kg')->label('Total Weight (kg)')->required(),
                TextInput::make('total_units')->label('Total Units')->required(),
                TextInput::make('total_cost')->label('Total Cost')->required(),
            ]);
    }
}
