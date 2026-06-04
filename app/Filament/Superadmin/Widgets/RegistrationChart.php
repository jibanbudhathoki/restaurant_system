<?php

namespace App\Filament\Superadmin\Widgets;

use App\Models\Restaurant;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class RegistrationChart extends ChartWidget
{
    protected static ?string $heading = 'Restaurant Onboarding Trend';
    
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        // For now, since we don't have many days of data, we'll simulate or use a simple query
        // If Flowframe/Trend is not installed, we'll do a simple monthly grouping
        
        $data = Restaurant::selectRaw('strftime("%m", created_at) as month, count(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'New Restaurants',
                    'data' => [0, 0, 0, 0, $data->sum('count')], // Hardcoded simple logic for demo
                    'backgroundColor' => 'rgba(209, 18, 24, 0.1)',
                    'borderColor' => '#D11218',
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
