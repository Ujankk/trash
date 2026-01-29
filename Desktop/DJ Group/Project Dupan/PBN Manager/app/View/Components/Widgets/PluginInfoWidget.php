<?php

namespace App\View\Components\Widgets;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Services\PluginUpdaterService;

class PluginInfoWidget extends Component
{
    public PluginUpdaterService $service;

    /**
     * Create a new component instance.
     */
    public function __construct(PluginUpdaterService $service)
    {
        $this->service = $service;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.widgets.plugin-info-widget', [
            'info' => $this->service->get()
        ]);
    }
}
