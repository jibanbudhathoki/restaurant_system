<?php

namespace App\Filament\Superadmin\Widgets;

use App\Models\Restaurant;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlatformOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Restaurants', Restaurant::count())
                ->description('Total registered cafes')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('Active Restaurants', Restaurant::where('is_active', true)->count())
                ->description('Verified & operational')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Total Users', User::count())
                ->description('Platform accounts')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
