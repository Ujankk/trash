<?php

namespace App\Tasks;

use App\Jobs\UpdateAllPluginJob;
use App\Tasks\Task;
use App\Tasks\TaskContract;
use App\Models\Task as ModelTask;

class UpdateAllPluginTask extends Task implements TaskContract
{
    public function init(): void
    {
        UpdateAllPluginJob::dispatch($this->task->id);
    }

    public static function getSuccessMessage(ModelTask $task): string
    {
        $website = $task->type;

        return "{$task->name} - {$website->name}";
    }

    public static function getErrorMessage(ModelTask $task): string
    {
        $website = $task->type;

        return "{$task->name} - {$website->name}";
    }
}
