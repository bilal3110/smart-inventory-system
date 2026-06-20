<?php

namespace App\Filament\Resources\Suppliers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action\Action;

class SuppliersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Name')->searchable()->sortable(),
                TextColumn::make('contact_info')->label('Contact Info')->searchable()->sortable(),
                TextColumn::make('address')->label('Address')->searchable()->sortable(),
                TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->state('WhatsApp')
                    ->url(
                        fn($record) =>
                        'https://wa.me/' . preg_replace('/\D/', '', $record->contact_info)
                    )
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
            ])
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
}
