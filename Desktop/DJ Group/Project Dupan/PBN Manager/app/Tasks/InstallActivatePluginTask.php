<?php

namespace App\Tasks;

use App\Jobs\InstallActivatePluginJob;
use App\Tasks\Task;
use App\Models\Task as ModelTask;
use App\Tasks\TaskContract;

class InstallActivatePluginTask extends Task implements TaskContract
{
    public function init(): void
    {
        InstallActivatePluginJob::dispatch($this->task->id);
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
