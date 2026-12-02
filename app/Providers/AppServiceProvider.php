<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {

    }

    public function boot(): void
    {
        Paginator::useTailwind();

        Password::defaults(fn () => Password::min(config('campus.password_min_length', 8))
            ->letters()
            ->numbers());
    }
}

