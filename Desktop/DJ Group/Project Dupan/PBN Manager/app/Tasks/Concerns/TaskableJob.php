<?php

namespace App\Tasks\Concerns;

use App\Events\TaskCompleteEvent;
use App\Events\TaskFailEvent;
use App\Models\Task;
use Throwable;
use Illuminate\Support\Facades\Log;

trait TaskableJob
{
    /**
     * Task Model Instance
     *
     * @var Task $task
     */
    protected Task $task;

    /**
     * Get Task By ID
     *
     * @param string $task
     * @return Task
     */
    public function getTaskById(string $task): Task
    {
        return Task::find($task);
    }

    /**
     * Set Task as Complete
     *
     * @return void
     */
    protected function completeTask(): void
    {
        $this->task->setAsCompleted();

        TaskCompleteEvent::dispatch($this->task);
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        Log::error($exception->getMessage());

        $this->task->setAsFailed();

        TaskFailEvent::dispatch($this->task);
    }
}
