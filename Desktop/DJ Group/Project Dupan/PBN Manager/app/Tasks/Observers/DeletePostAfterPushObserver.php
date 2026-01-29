<?php

namespace App\Tasks\Observers;

use App\Models\Post;
use App\Tasks\Observers\Observer;
use App\Tasks\Observers\ObserverContract;

class DeletePostAfterPushObserver extends Observer implements ObserverContract
{
    public static function complete($observer): void
    {
        $task = $observer->tasks()->first();

        Post::withLocked()->whereIn('id', $task->property['posts'])->delete();
    }
}
