<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Billing extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static string $view = 'filament.pages.billing';

    public $restaurant;
    public $plan;
    public $trialDaysRemaining;

    public function mount()
    {
        $this->restaurant = \Filament\Facades\Filament::getTenant();
        
        if (!$this->restaurant) {
            abort(404);
        }
        
        $this->plan = $this->restaurant->plan;
        
        if ($this->restaurant->trial_ends_at) {
            $this->trialDaysRemaining = now()->diffInDays($this->restaurant->trial_ends_at, false);
        }
    }

    protected function getViewData(): array
    {
        return [
            'restaurant' => $this->restaurant,
            'plan' => $this->plan,
            'trialDaysRemaining' => $this->trialDaysRemaining,
        ];
    }
}
