<?php

namespace App\Providers;

use App\Listeners\LogRoleAttached;
use App\Listeners\LogRoleDetached;
use App\Listeners\LogWalletTransaction;
use Bavix\Wallet\Internal\Events\TransactionCreatedEvent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Events\RoleAttached;
use Spatie\Permission\Events\RoleDetached;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            TransactionCreatedEvent::class,
            LogWalletTransaction::class
        );

        Event::listen(
            RoleAttached::class,
            LogRoleAttached::class
        );

        Event::listen(
            RoleDetached::class,
            LogRoleDetached::class
        );
    }
}
