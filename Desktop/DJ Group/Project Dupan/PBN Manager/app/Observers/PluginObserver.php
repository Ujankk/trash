<?php

namespace App\Observers;

use App\Models\Plugin;

class PluginObserver
{
    /**
     * Handle the Plugin "created" event.
     */
    public function created(Plugin $plugin): void
    {
        //
    }

    /**
     * Handle the Plugin "updated" event.
     */
    public function updated(Plugin $plugin): void
    {
        //
    }

    /**
     * Handle the Plugin "deleted" event.
     */
    public function deleted(Plugin $plugin): void
    {
        //
    }

    /**
     * Handle the Plugin "restored" event.
     */
    public function restored(Plugin $plugin): void
    {
        //
    }

    /**
     * Handle the Plugin "force deleted" event.
     */
    public function forceDeleted(Plugin $plugin): void
    {
        //
    }
}
