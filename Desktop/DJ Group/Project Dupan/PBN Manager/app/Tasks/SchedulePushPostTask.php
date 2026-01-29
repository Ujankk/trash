<?php

namespace App\Tasks;

use App\Jobs\PushSinglePostJob;
use App\Models\Post;
use App\Models\Task as ModelTask;
use App\Tasks\Task;
use App\Tasks\TaskContract;

class SchedulePushPostTask extends Task implements TaskContract
{
    public function init(): void
    {
        PushSinglePostJob::dispatch($this->task->id);
    }

    public static function getSuccessMessage(ModelTask $task): string
    {
        $website = $task->type;
        $post = Post::withLocked()->find($task->property['post']);

        return "{$task->name} - {$post->title} to {$website->name}";
    }

    public static function getErrorMessage(ModelTask $task): string
    {
        $website = $task->type;
        $post = Post::withLocked()->find($task->property['post']);

        return "{$task->name} - {$post->title} to {$website->name}";
    }
}
