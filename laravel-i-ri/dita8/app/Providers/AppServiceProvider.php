<?php

namespace App\Providers;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Leja manage jepet vetëm nëse ID-ja e përdoruesit përputhet me pronarin e idesë.
        Gate::define('manage', fn (User $user, Idea $idea) => $user->id === $idea->user_id);
    }
}
