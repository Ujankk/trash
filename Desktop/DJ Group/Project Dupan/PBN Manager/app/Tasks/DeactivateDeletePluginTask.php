<?php

namespace App\Tasks;

use App\Jobs\DeactivateDeletePluginJob;
use App\Tasks\Task;
use App\Models\Task as ModelTask;
use App\Tasks\TaskContract;

class DeactivateDeletePluginTask extends Task implements TaskContract
{
    public function init(): void
    {
        DeactivateDeletePluginJob::dispatch($this->task->id);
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
