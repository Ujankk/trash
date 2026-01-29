<?php

namespace App\Tasks;

use App\Jobs\UpdateAllThemeJob;
use App\Tasks\Task;
use App\Tasks\TaskContract;
use App\Models\Task as ModelTask;

class UpdateAllThemeTask extends Task implements TaskContract
{
    public function init(): void
    {
        UpdateAllThemeJob::dispatch($this->task->id);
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
