<?php

namespace App\Actions;

use App\Models\Task;
use App\Services\WordpressThemeService;
use Facades\App\Services\WordpressApiService;

class InstallThemeAction extends Action implements ActionContract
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
        $response = $service->install($this->task->property);
        $this->task->setResponse($response->json());
    }
}
