<?php

namespace App\Providers;

use App\Models\Pencairan;
use App\Models\Setoran;
use App\Policies\PencairanPolicy;
use App\Policies\SetoranPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Setoran::class => SetoranPolicy::class,
        Pencairan::class => PencairanPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}
