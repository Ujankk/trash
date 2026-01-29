<?php

namespace App\Actions;

use App\Exceptions\WordpressInvalidToken;
use App\Models\Post;
use App\Models\Task;
use App\Services\WordpressPostService;

class PushPostAction extends Action implements ActionContract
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
        $property = $this->task->property;
        $response = $service->push($this->getPosts($property['posts'], $property['post_status']));
        $this->task->setResponse($response->json());

        if ($response->status() == 401) {
            throw new WordpressInvalidToken;
        }
    }

    private function getPosts($postIds, $postStatus)
    {
        $posts = [];

        foreach (Post::withLocked()->whereIn('id', $postIds)->get() as $post) {
            $posts[] = [
                'title' => $post->title,
                'content' => $post->content,
                'categories' => $post->getSelectedCategories(),
                'tags' => $post->getSelectedTags(),
                'featured_image' => $post->getFeaturedImage(),
                'post_status' => $postStatus,
                'meta_slug' => $post->meta_slug,
                'meta_focus_keyphrase' => $post->meta_focus_keyphrase,
                'meta_description' => $post->meta_description,
            ];
        }

        return $posts;
    }
}
