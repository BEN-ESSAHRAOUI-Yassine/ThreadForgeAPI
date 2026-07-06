<?php

namespace App\Providers;

use App\Models\Blueprint;
use App\Models\GeneratedPost;
use App\Models\RawContent;
use App\Policies\BlueprintPolicy;
use App\Policies\GeneratedPostPolicy;
use App\Policies\RawContentPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Blueprint::class => BlueprintPolicy::class,
        RawContent::class => RawContentPolicy::class,
        GeneratedPost::class => GeneratedPostPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
