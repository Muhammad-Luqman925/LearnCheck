<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Hidden;

class Login extends BaseLogin
{
    /**
     * Kita override (timpa) fungsi bawaan Filament yang memunculkan checkbox Remember Me.
     * Kita ganti jadi input tersembunyi (Hidden) dengan nilai false.
     */
    protected function getRememberFormComponent(): Component
    {
        return Hidden::make('remember')
            ->default(false);
    }
}