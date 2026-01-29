<?php

namespace App\Jobs;

use App\Actions\DeactivateDeletePluginAction;
use App\Tasks\Concerns\TaskableJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeactivateDeletePluginJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TaskableJob;

    /**
     * Create a new job instance.
     */
    public function __construct(string $task)
    {
        $this->task = $this->getTaskById($task);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $action = new DeactivateDeletePluginAction($this->task);
        $action->action();

        $this->completeTask();
    }
}
