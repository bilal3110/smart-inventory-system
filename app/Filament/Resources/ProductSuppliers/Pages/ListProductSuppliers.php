<?php

namespace App\Filament\Resources\ProductSuppliers\Pages;

use App\Filament\Resources\ProductSuppliers\ProductSupplierResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class ListProductSuppliers extends ListRecords
{
    protected static string $resource = ProductSupplierResource::class;

    #[Url]
    public ?int $product_id = null;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getTableQuery(): Builder
    {
        return ProductSupplierResource::getEloquentQuery()
            ->when($this->product_id, fn (Builder $query) => $query->where('product_id', $this->product_id));
    }
}
