<?php

namespace App\Livewire\SaaS;

use App\Models\Restaurant;
use Livewire\Component;

class RestaurantLogin extends Component
{
    public $subdomain = '';
    public $email = '';
    public $mode = 'subdomain'; // subdomain or email
    public $found_restaurants = [];

    public function toggleMode()
    {
        $this->mode = $this->mode === 'subdomain' ? 'email' : 'subdomain';
        $this->resetErrorBag();
        $this->found_restaurants = [];
    }

    public function findByEmail()
    {
        $this->validate([
            'email' => 'required|email',
        ]);

        $this->found_restaurants = Restaurant::where('email', $this->email)->get();

        if ($this->found_restaurants->count() === 0) {
            $this->addError('email', 'No restaurants found for this email address.');
        }
    }

    public function redirectToDashboard()
    {
        $this->validate([
            'subdomain' => 'required|string',
        ]);

        $restaurant = Restaurant::where('subdomain', $this->subdomain)->first();

        if ($restaurant) {
            return redirect()->to('http://' . $this->subdomain . '.' . config('app.domain') . '/admin');
        }

        $this->addError('subdomain', 'We couldn\'t find a restaurant with that name. Please check and try again.');
    }

    public function render()
    {
        return view('livewire.saa-s.restaurant-login');
    }
}
