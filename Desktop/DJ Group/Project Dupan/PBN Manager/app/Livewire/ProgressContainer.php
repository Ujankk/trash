<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class ProgressContainer extends Component
{
    public function getListeners()
    {
        return [
            'new-notification' => '$refresh',
        ];
    }

    public function render()
    {
        return view('livewire.progress-container', [
            'tasks' => $this->getTasks(),
            'unread' => auth()->user()->getUnreadTaskCount(),
        ]);
    }

    public function getTasks()
    {
        return Task::selectRaw('tasks.*, IF(user_tasks.id IS NULL, 1, 0) AS is_new')
            ->leftJoin('user_tasks', 'user_tasks.task_id', 'tasks.id')
            ->limit(10)->orderBy('tasks.created_at', 'desc')->get();
    }
}
