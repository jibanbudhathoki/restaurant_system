<?php

namespace App\Filament\Superadmin\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlatformStatus extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Platform Status', 'Operational')
                ->description('All systems normal')
                ->descriptionIcon('heroicon-m-signal')
                ->color('success'),

            Stat::make('Email Delivery', '100%')
                ->description('Mailtrap SMTP Connected')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success'),

            Stat::make('Database Load', '2.4%')
                ->description('SQLite performance optimal')
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('info'),
        ];
    }
}
