<?php

namespace App\Livewire\SaaS;

use Livewire\Component;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class VerifyCode extends Component
{
    public $code;

    public function mount()
    {
        if (!Auth::check() || Auth::user()->is_verified) {
            return redirect()->to('/');
        }
    }

    public function verify()
    {
        $user = Auth::user();

        // Use non-strict comparison in case of type mismatch
        if ($this->code == $user->verification_code) {
            $user->update([
                'is_verified' => true,
                'verification_code' => null,
            ]);

            session()->flash('message', 'Account verified successfully!');

            $restaurant = $user->restaurants()->first();
            $domain = parse_url(config('app.url'), PHP_URL_HOST);
            
            $url = "http://{$restaurant->subdomain}.{$domain}/admin";
            
            // Log for debugging
            \Illuminate\Support\Facades\Log::info("User verified. Redirecting to: " . $url);
            
            return redirect()->to($url);
        }

        session()->flash('error', 'Invalid verification code. Please try again.');
    }

    public function resend()
    {
        $user = Auth::user();
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $user->update([
            'verification_code' => $code,
        ]);

        $user->notify(new \App\Notifications\VerificationCodeNotification($code));

        Notification::make()
            ->title('Code Resent')
            ->success()
            ->send();
    }

    public function render()
    {
        return view('livewire.saa-s.verify-code')
            ->layout('components.layouts.platform', [
                'title' => 'Verify Your Account | NepCafe',
                'hideNavbar' => true,
                'hideFooter' => true
            ]);
    }
}
