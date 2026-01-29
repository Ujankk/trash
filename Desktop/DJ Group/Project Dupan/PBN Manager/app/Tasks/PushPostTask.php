<?php

namespace App\Tasks;

use App\Tasks\Task;
use App\Models\Post;
use App\Jobs\PushPostJob;
use App\Models\Task as ModelTask;
use App\Tasks\TaskContract;

class PushPostTask extends Task implements TaskContract
{
    public function init(): void
    {
        PushPostJob::dispatch($this->task->id);
    }

    public static function getSuccessMessage(ModelTask $task): string
    {
        $website = $task->type;
        $totalPosts = count($task->property['posts']);

        return "{$task->name} - {$totalPosts} posts to {$website->name}";
    }

    public static function getErrorMessage(ModelTask $task): string
    {
        $website = $task->type;
        $totalPosts = count($task->property['posts']);

        return "{$task->name} - {$totalPosts} posts to {$website->name}";
    }
}
