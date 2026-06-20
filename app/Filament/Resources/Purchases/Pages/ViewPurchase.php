<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchasesResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\IconEntry;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Colors\Color;

class ViewPurchase extends ViewRecord
{
    protected static string $resource = PurchasesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->schema([

            Section::make('Purchase Details')
                ->description('Core information about this purchase record.')
                ->icon('heroicon-o-shopping-bag')
                ->columns(2)
                ->schema([
                    TextEntry::make('product.name')
                        ->label('Product')
                        ->icon('heroicon-o-cube')
                        ->weight(FontWeight::SemiBold)
                        ->placeholder('No product linked'),

                    TextEntry::make('supplier.name')
                        ->label('Supplier')
                        ->icon('heroicon-o-building-storefront')
                        ->weight(FontWeight::SemiBold)
                        ->placeholder('No supplier linked')
                        ->badge()
                        ->color(Color::Blue),

                    TextEntry::make('created_at')
                        ->label('Created At')
                        ->icon('heroicon-o-calendar-days')
                        ->dateTime('D, d M Y • h:i A')
                        ->columnSpanFull(),
                ]),

            Section::make('Quantity Breakdown')
                ->description('How much was purchased and how it\'s measured.')
                ->icon('heroicon-o-scale')
                ->columns(2)
                ->collapsible()
                ->schema([
                    TextEntry::make('total_weight_kg')
                        ->label('Total Weight')
                        ->suffix(' kg')
                        ->icon('heroicon-o-scale')
                        ->weight(FontWeight::Bold)
                        ->numeric(decimalPlaces: 2)
                        ->placeholder('—'),

                    TextEntry::make('total_units')
                        ->label('Total Units')
                        ->icon('heroicon-o-hashtag')
                        ->weight(FontWeight::Bold)
                        ->numeric()
                        ->placeholder('—'),

                    TextEntry::make('kg_per_unit')
                        ->label('Kg per Unit')
                        ->suffix(' kg')
                        ->icon('heroicon-o-beaker')
                        ->numeric(decimalPlaces: 3)
                        ->placeholder('—'),
                ]),

            Section::make('Cost Summary')
                ->description('Breakdown of what this purchase cost.')
                ->icon('heroicon-o-banknotes')
                ->columns(2)
                ->collapsible()
                ->schema([
                    TextEntry::make('total_cost')
                        ->label('Total Cost')
                        ->prefix('PKR ')
                        ->icon('heroicon-o-currency-dollar')
                        ->weight(FontWeight::ExtraBold)
                            ->size(TextSize::Large)
                        ->color(Color::Emerald)
                        ->numeric(decimalPlaces: 2, thousandsSeparator: ',')
                        ->copyable()
                        ->copyMessage('Total cost copied!')
                        ->placeholder('—'),

                    TextEntry::make('unit_cost')
                        ->label('Unit Cost')
                        ->prefix('PKR ')
                        ->icon('heroicon-o-tag')
                        ->weight(FontWeight::SemiBold)
                        ->color(Color::Amber)
                        ->numeric(decimalPlaces: 2, thousandsSeparator: ',')
                        ->copyable()
                        ->copyMessage('Unit cost copied!')
                        ->placeholder('—'),
                ]),

        ]);
    }
}
