<?php

namespace App\Actions;

use App\Models\Post;
use App\Models\Task;
use App\Services\WordpressPostService;

class DeletePostAction extends Action implements ActionContract
{
    /**
     * Task model instance
     *
     * @var Task
     */
    protected Task $task;

    /**
     * Construct
     *
     * @param Task $task
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function action(): void
    {
        $service = new WordpressPostService($this->task->type->id);
        $response = $service->delete($this->getPostSlugs($this->task->property['posts']));
        $this->task->setResponse($response->json());
    }

    private function getPostSlugs($postIds)
    {
        return Post::withLocked()->whereIn('id', $postIds)->get()->pluck('slug');
    }
}
