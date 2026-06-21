<?php

namespace App\Filament\Pages;

class Dashboard extends \Filament\Pages\Dashboard
{
    public function boot(): void
    {
        // Skip the vendor dashboard hook that returns the wrong view type.
    }
}
