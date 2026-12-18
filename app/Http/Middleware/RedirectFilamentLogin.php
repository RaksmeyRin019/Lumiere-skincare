<?php

namespace App\Http\Middleware;

use Filament\Http\Middleware\Authenticate as Middleware;

class RedirectFilamentLogin extends Middleware
{
    protected function redirectTo($request): ?string
    {
        return route('login');
    }
}
