<?php

namespace App\Filament\Resources\Purchases;

use App\Filament\Resources\Purchases\Pages\CreatePurchases;
use App\Filament\Resources\Purchases\Pages\EditPurchases;
use App\Filament\Resources\Purchases\Pages\ListPurchases;
use App\Filament\Resources\Purchases\Pages\ViewPurchase;
use App\Filament\Resources\Purchases\Schemas\PurchasesForm;
use App\Filament\Resources\Purchases\Tables\PurchasesTable;
use App\Models\Purchases;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PurchasesResource extends Resource
{
    protected static ?string $model = Purchases::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Purchases';

    public static function form(Schema $schema): Schema
    {
        return PurchasesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PurchasesTable::configure($table);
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
            'index' => ListPurchases::route('/'),
            'create' => CreatePurchases::route('/create'),
            'view' => ViewPurchase::route('/{record}'),
            'edit' => EditPurchases::route('/{record}/edit'),
        ];
    }
}
