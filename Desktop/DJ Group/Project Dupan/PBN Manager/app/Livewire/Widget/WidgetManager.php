<?php

namespace App\Livewire\Widget;

use App\Models\Widget;
use Livewire\Component;

class WidgetManager extends Component
{
    public function render()
    {
        return view('livewire.widget.widget-manager', [
            'widgets' => Widget::all()
        ]);
    }
}
