<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    protected static string $view = 'filament.pages.auth.login';

    public function authenticate(): ?\Filament\Http\Responses\Auth\Contracts\LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (\Illuminate\Cache\RateLimiting\UnlimitedException $exception) {
            return null;
        }

        $data = $this->form->getState();

        if (! auth()->attempt($this->getCredentialsFromFormData($data), $data['remember'] ?? false)) {
            $this->throwFailureValidationException();
        }

        $user = auth()->user();
        $tenant = \Filament\Facades\Filament::getTenant();

        // Check if user has access to this specific tenant
        // If not, instantly logout and fail as if credentials were wrong
        if ($tenant && ! $user->canAccessTenant($tenant)) {
            auth()->logout();
            $this->throwFailureValidationException();
        }

        session()->regenerate();

        return app(\Filament\Http\Responses\Auth\Contracts\LoginResponse::class);
    }
}
