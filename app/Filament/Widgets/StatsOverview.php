<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Table;
use App\Models\MenuItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Revenue', 'NPR ' . number_format(Order::where('status', 'completed')->sum('total_price'), 2))
                ->description('Total completed sales')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Active Orders', Order::whereIn('status', ['pending', 'processing'])->count())
                ->description('Orders in kitchen')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'),
            Stat::make('Available Tables', Table::where('status', 'available')->count())
                ->description('Ready for seating')
                ->descriptionIcon('heroicon-m-table-cells')
                ->color('info'),
        ];
    }
}
