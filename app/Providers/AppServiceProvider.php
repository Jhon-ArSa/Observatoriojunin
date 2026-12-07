<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach (['admin', 'analista', 'revisor', 'equipo'] as $ability) {
            Gate::define($ability, fn ($user) => DB::table('staff_roles')->where('user_id', $user->id)->whereIn('role', $ability === 'equipo' ? ['admin', 'analista', 'revisor'] : ['admin', $ability])->exists());
        }
    }
}
