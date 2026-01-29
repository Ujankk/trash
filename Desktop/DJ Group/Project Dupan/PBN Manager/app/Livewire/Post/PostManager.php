<?php

namespace App\Livewire\Post;

use App\Models\Post;
use App\Models\PostStatus;
use App\Models\Website;
use Livewire\Component;
use Livewire\WithPagination;

class PostManager extends Component
{
    use WithPagination;

    public $postPushList = [];

    public function getListeners()
    {
        return [
            'refresh-post-manager' => 'refresh',
        ];
    }

    public function getSelectedCount()
    {
        return is_array($this->postPushList) ? count($this->postPushList) : 0;
    }

    public function render()
    {
        return view('livewire.post.post-manager', [
            'posts' => Post::latest()->paginate(10),
            'postStatus' => PostStatus::get()
        ]);
    }

    public function refresh()
    {
        $this->render();
    }
}
