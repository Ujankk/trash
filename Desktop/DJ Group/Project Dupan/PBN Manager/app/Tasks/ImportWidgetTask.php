<?php

namespace App\Tasks;

use App\Tasks\Task;
use App\Jobs\ImportWidgetJob;
use App\Models\Task as ModelTask;
use App\Tasks\TaskContract;

class ImportWidgetTask extends Task implements TaskContract
{
    public function init(): void
    {
        ImportWidgetJob::dispatch($this->task->id);
    }

    public static function getSuccessMessage(ModelTask $task): string
    {
        $website = $task->type;
        return "Import widget - {$website->name}";
    }

    public static function getErrorMessage(ModelTask $task): string
    {
        $website = $task->type;
        return "Import widget - {$website->name}";
    }
}
