<?php

namespace App\Filament\Superadmin\Pages;

use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Actions\Action;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Component;
use Illuminate\Contracts\Support\Htmlable;

class SuperAdminLogin extends BaseLogin
{
    protected static string $view = 'filament.superadmin.pages.auth.login';

    public function mount(): void
    {
        parent::mount();

        // Optional: Pre-fill for testing if you want
        // $this->form->fill([
        //     'email' => 'jibanbudhathoki.co@gmail.com',
        //     'password' => 'admin123',
        // ]);
    }

    public function getTitle(): string | Htmlable
    {
        return 'Control Center Access';
    }

    public function getHeading(): string | Htmlable
    {
        return 'Secure Portal';
    }
}
