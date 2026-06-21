<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrdersResource;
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

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrdersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->schema([

            Section::make('Order Details')
                ->description('Core information about this order record.')
                ->icon('heroicon-o-shopping-cart')
                ->columns(2)
                ->schema([
                    TextEntry::make('product.name')
                        ->label('Product')
                        ->icon('heroicon-o-cube')
                        ->weight(FontWeight::SemiBold)
                        ->placeholder('No product linked'),

                    TextEntry::make('customer.name')
                        ->label('Customer')
                        ->icon('heroicon-o-user')
                        ->weight(FontWeight::SemiBold)
                        ->placeholder('No customer linked')
                        ->badge()
                        ->color(Color::Green),

                    TextEntry::make('created_at')
                        ->label('Created At')
                        ->icon('heroicon-o-calendar-days')
                        ->dateTime('D, d M Y • h:i A')
                        ->columnSpanFull(),
                ]),

            Section::make('Quantity Breakdown')
                ->description('How much was ordered and how it\'s measured.')
                ->icon('heroicon-o-scale')
                ->columns(2)
                ->collapsible()
                ->schema([
                    TextEntry::make('units')
                        ->label('Units')
                        ->icon('heroicon-o-cube-transparent')
                        ->weight(FontWeight::Medium)
                        ->placeholder('No units specified'),
                    TextEntry::make('unit_price')
                        ->label('Unit Price')
                        ->icon('heroicon-o-currency-dollar')
                        ->weight(FontWeight::Medium)
                        ->placeholder('No unit price specified')
                        ->prefix('PKR '),
                ]),

            Section::make('Financial Summary')
                ->description('Key financial metrics for this order.')
                ->icon('heroicon-o-chart-bar')
                ->columns(2)
                ->collapsible()
                ->schema([
                    TextEntry::make('total_price')
                        ->label('Total Price')
                        ->icon('heroicon-o-currency-dollar')
                        ->weight(FontWeight::ExtraBold)
                        ->size(TextSize::Large)
                        ->color(Color::Emerald)
                        ->numeric(decimalPlaces: 2, thousandsSeparator: ',')
                        ->copyable()
                        ->placeholder('Total price not calculated')
                        ->prefix('PKR '),
                    TextEntry::make('profit')
                        ->label('Profit')
                        ->icon('heroicon-o-chart-bar')
                        ->weight(FontWeight::Bold)
                        ->size(TextSize::Large)
                        ->color(Color::Amber)
                        ->numeric(decimalPlaces: 2, thousandsSeparator: ',')
                        ->copyable()
                        ->placeholder('Profit not calculated')
                        ->prefix('PKR '),
                ]),

        ]);
    }
}
