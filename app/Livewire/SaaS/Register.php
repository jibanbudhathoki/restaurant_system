<?php

namespace App\Livewire\SaaS;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use Filament\Notifications\Notification;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $restaurant_name;
    public $subdomain;
    public $plan_slug;
    public $selected_plan;

    public function mount()
    {
        $this->plan_slug = request()->query('plan');
        if ($this->plan_slug) {
            $this->selected_plan = \App\Models\Plan::where('slug', $this->plan_slug)->first();
        }
    }

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'restaurant_name' => 'required|string|max:255',
        'subdomain' => 'required|alpha_dash|unique:restaurants,subdomain',
    ];

    public function updatedRestaurantName($value)
    {
        if (empty($this->subdomain)) {
            $this->subdomain = Str::slug($value);
        }
    }

    public function register()
    {
        $this->validate();

        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            // 1. Create User
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => 'manager',
            ]);

            // 2. Create Restaurant
            $restaurant = Restaurant::create([
                'name' => $this->restaurant_name,
                'subdomain' => $this->subdomain,
                'owner_id' => $user->id,
                'plan_id' => $this->selected_plan?->id,
                'trial_ends_at' => now()->addDays(14),
            ]);

            // 3. Link User to Restaurant
            $user->restaurants()->attach($restaurant->id);

            // 4. Create Default Settings
            $restaurant->settings()->create([
                'site_name' => $this->restaurant_name,
            ]);

            // 5. Create Default Category
            $restaurant->categories()->create([
                'name' => 'General',
                'slug' => 'general',
            ]);

            // 6. Generate Verification Code
            $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $user->update([
                'verification_code' => $code,
            ]);

            // 7. Send Notification
            $user->notify(new \App\Notifications\VerificationCodeNotification($code));

            \Illuminate\Support\Facades\DB::commit();

            auth()->login($user);

            return redirect()->route('saas.verify');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            Notification::make()
                ->title('Registration Failed')
                ->body('Something went wrong during registration. Please try again.')
                ->danger()
                ->send();
            return;
        }
    }

    public function render()
    {
        $domain = parse_url(config('app.url'), PHP_URL_HOST);
        return view('livewire.saa-s.register', [
            'domain' => $domain
        ])->layout('components.layouts.platform', [
            'title' => 'Register Your Restaurant | NepCafe',
            'hideNavbar' => true,
            'hideFooter' => true
        ]);
    }
}
