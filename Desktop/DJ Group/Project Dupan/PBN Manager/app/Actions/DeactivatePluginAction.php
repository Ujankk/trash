<?php

namespace App\Actions;

use App\Models\Task;
use App\Services\WordpressPluginService;

class DeactivatePluginAction extends Action implements ActionContract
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
        $service = new WordpressPluginService($this->task->type->id);
        $response = $service->deactivate($this->task->property);
        $this->task->setResponse($response->json());
    }
}
