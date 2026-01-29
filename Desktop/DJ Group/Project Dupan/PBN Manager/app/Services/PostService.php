<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Website;
use App\Tasks\PushPostTask;
use App\Tasks\DeletePostTask;
use App\Tasks\SchedulePushPostTask;
use App\Tasks\Observers\DeletePostAfterPushObserver;
use App\Tasks\Observers\DeleteSinglePostAfterPushObserver;

class PostService
{
    protected array $website;

    protected $observerId = null;

    public function setWebsite($website)
    {
        if (is_array($website)) {
            $this->website = $website;
        } else {
            $this->website = [$website];
        }

        return $this;
    }

    public function bulkPush($posts, $status, $deleteAfter)
    {
        if ($deleteAfter) {
            $observer = DeletePostAfterPushObserver::init(count($this->website));
            $this->observerId = $observer->id;

            foreach (Post::withLocked()->whereIn('id', $posts)->get() as $post) {
                $post->lock();
            }
        }

        foreach ($this->website as $website) {
            $task = new PushPostTask(['posts' => $posts, 'post_status' => $status], Website::class, $website, $this->observerId);
            $task->init();
        }

    }

    public function bulkDelete($posts, $deleteAfter)
    {
        if ($deleteAfter) {
            $observer = DeletePostAfterPushObserver::init(count($this->website));
            $this->observerId = $observer->id;

            foreach (Post::withLocked()->whereIn('id', $posts)->get() as $post) {
                $post->lock();
            }
        }

        foreach ($this->website as $website) {
            $task = new DeletePostTask(['posts' => $posts], Website::class, $website, $this->observerId);
            $task->init();
        }
    }

    public function schedulerPush($scheduler)
    {
        if ($scheduler->delete_after) {
            $observer = DeleteSinglePostAfterPushObserver::init(1);
            $this->observerId = $observer->id;
            $scheduler->post->lock();
        }

        $task = new SchedulePushPostTask(['post' => $scheduler->post_id, 'post_status' => $scheduler->post_status], Website::class, $this->website[0], $this->observerId, function() use ($scheduler) {
            $scheduler->setAsCompleted();
        });

        $task->init();
    }
}
