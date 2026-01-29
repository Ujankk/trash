<?php

namespace App\Livewire\Scheduler;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class PostTable extends Component
{
    use WithPagination;

    public $selected = [];

    public function render()
    {
        return view('livewire.scheduler.post-table', [
            'posts' => Post::latest()->paginate(15)
        ]);
    }
}
