<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogRoleAttached
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {

        activity()
            ->performedOn($event->model) // usually User
            ->causedBy(auth()->user())
            ->withProperties([
                'roles' => $event->roles->pluck('name'),
            ])
            ->log('Role attached');
    }
}
