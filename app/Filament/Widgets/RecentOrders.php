<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use app\Models\Orders;
use App\Models\Orders as ModelsOrders;
use Filament\Tables\Actions\Action;
use App\Filament\Resources\Orders\OrdersResource;
use Filament\Actions\Action as ActionsAction;
use Filament\Tables\Columns\TextColumn;

class RecentOrders extends TableWidget
{
    protected static ?int $sort = 3; // Position on dashboard

    // protected int | string | array $columnSpan = 'full'; // Full width

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ModelsOrders::query()
                    ->latest()
                    ->limit(10) // Show 10 most recent orders
            )
            ->columns([
                TextColumn::make('id')
                    ->label('Order #')
                    ->sortable(),

                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->sortable(),

                TextColumn::make('units')
                    ->label('Total Units')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'completed',
                        'warning' => 'pending',
                        'danger' => 'cancelled',
                        'info' => 'processing',
                    ])
                    ->sortable(),
            ])
            ->actions([])
            ->headerActions([
                ActionsAction::make('view_all_orders')
                    ->label('View All Orders')
                    ->icon('heroicon-o-arrow-right')
                    ->url(OrdersResource::getUrl('index')),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getTableHeading(): string
    {
        return 'Recent Orders';
    }
}
