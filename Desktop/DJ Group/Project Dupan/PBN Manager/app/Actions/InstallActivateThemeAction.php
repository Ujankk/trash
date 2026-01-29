<?php

namespace App\Actions;

use App\Models\Task;
use App\Services\WordpressThemeService;

class InstallActivateThemeAction extends Action implements ActionContract
{
    /**
     * Task model instance
     *
     * @var Task
     */
    protected Task $task;

    /**
     * Construct
     *
     * @param Task $task
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function action(): void
    {
        $service = new WordpressThemeService($this->task->type->id);
        $response = $service->installActivate($this->task->property['themes'], $this->task->property['active_theme']);
        $this->task->setResponse($response->json());
    }
}
