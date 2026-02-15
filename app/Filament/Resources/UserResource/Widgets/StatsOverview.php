<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('All registered users')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]) // Sample data, replace with real data if needed
                ->url(route('filament.sheraz.resources.users.index')), // Update with your user resource route
                
            // You can add more stats here later
            // Stat::make('Another Metric', 'Value')
            //     ->description('Description')
            //     ->color('warning'),
        ];
    }
    
    public static function canView(): bool
    {
        // Optional: Add authorization logic
        return true;
    }
}