<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * The app has no generic `login` route (auth happens through the Filament
     * admin panel), so fall back to the panel's own login route instead.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        if (Route::has('filament.admin.auth.login')) {
            return route('filament.admin.auth.login');
        }

        return Route::has('login') ? route('login') : null;
    }
}
