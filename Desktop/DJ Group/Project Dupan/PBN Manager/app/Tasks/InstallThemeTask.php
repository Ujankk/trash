<?php

namespace App\Tasks;

use App\Jobs\InstallThemeJob;
use App\Models\Task as ModelTask;
use App\Tasks\Task;
use App\Tasks\TaskContract;

class InstallThemeTask extends Task implements TaskContract
{
    public function init(): void
    {
        InstallThemeJob::dispatch($this->task->id);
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
