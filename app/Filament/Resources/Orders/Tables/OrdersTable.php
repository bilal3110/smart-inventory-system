<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')->label('Product')->searchable()->sortable(),
                TextColumn::make('customer.name')->label('Customer')->searchable()->sortable(),
                TextColumn::make('units')->label('Units')->searchable()->sortable(),
                TextColumn::make('unit_price')->label('Unit Price')->searchable()->sortable()->prefix('PKR '),
                TextColumn::make('total_price')->label('Total Price')->searchable()->sortable()->prefix('PKR '),
                TextColumn::make('cost_price')->label('Cost Price')->searchable()->sortable()->prefix('PKR '),
                TextColumn::make('profit')->label('Profit')->searchable()->sortable()->prefix('PKR '),
                TextColumn::make('created_at')->label('Created At')->dateTime()->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
