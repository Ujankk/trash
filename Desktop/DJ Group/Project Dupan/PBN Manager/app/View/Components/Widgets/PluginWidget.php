<?php

namespace App\View\Components\Widgets;

use App\Models\Plugin;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PluginWidget extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.widgets.plugin-widget', [
            'count' => Plugin::count()
        ]);
    }
}
