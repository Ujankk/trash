<?php

namespace App\Tasks;

use App\Tasks\Task;
use App\Models\Widget;
use App\Jobs\PushWidgetJob;
use App\Models\Task as ModelTask;
use App\Tasks\TaskContract;

class PushWidgetTask extends Task implements TaskContract
{
    public function init(): void
    {
        PushWidgetJob::dispatch($this->task->id);
    }

    public static function getSuccessMessage(ModelTask $task): string
    {
        $website = $task->type;
        $widget = Widget::find($task->property['widget']);

        return "{$task->name} [{$widget->name}] - {$website->name}";
    }

    public static function getErrorMessage(ModelTask $task): string
    {
        $website = $task->type;
        $widget = Widget::find($task->property['widget']);

        return "{$task->name} [{$widget->name}] - {$website->name}";
    }
}
