<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\User;
use App\Permission;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
{
    $this->registerPolicies();

    if(Schema::hasTable('permissions')){
        $permissions = Permission::with('roles')->get();
        foreach ($permissions as $permission) {
            Gate::define($permission->name, function(User $user) use ($permission) {
                return $user->hasPermission($permission);
            });
        }

        // SuperUser continua liberado
        Gate::before(function (User $user, $permission) {
            if($user->hasAnyRoles('SuperUser')) return true;
        });

        // 🔹 Gate composto para Viagens
        Gate::define('viagem-acesso', function(User $user) {
            return $user->hasPermission(
                \App\Permission::where('name', 'validar-viagem')->first()
            ) || $user->hasPermission(
                \App\Permission::where('name', 'solicitar-viagem')->first()
            );
        });

    }
}

}
