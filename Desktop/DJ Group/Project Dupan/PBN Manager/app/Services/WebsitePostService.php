<?php

namespace App\Services;

use App\Models\WebsitePost;
use App\Wordpress\PostBody;
use Illuminate\Support\Facades\Storage;

class WebsitePostService
{
    /**
     * Website ID
     *
     * @var string
     */
    protected string $websiteId;

    /**
     * Wordpress Post Service
     *
     * @var wordpressPostService
     */
    protected wordpressPostService $wordpressPostService;

    /**
     * Construct
     *
     * @param string $websiteId
     */
    public function __construct(string $websiteId)
    {
        $this->websiteId = $websiteId;
        $this->wordpressPostService = new WordpressPostService($websiteId);
    }

    public function create(array $data)
    {
        $featuredImage = '';

        if ($data['featured_image_url']) {
            $featuredImage = $data['featured_image_url'];
        } elseif ($data['featured_image_file']) {
            $path = $data['featured_image_file']->store('/', 'image');
            $featuredImage = Storage::disk('image')->url($path);
        }

        $postBody = new PostBody([
            'title' => $data['title'],
            'content' => $data['content'],
            'status' => $data['status'],
            'categories' => $data['categories'],
            'tags' => $data['tags'],
            'featured_image' => $featuredImage,
            'meta_slug' => $data['meta_slug'],
            'meta_focus_keyphrase' => $data['meta_focus_keyphrase'],
            'meta_description' => $data['meta_description'],
        ]);

        $response = $this->wordpressPostService->push($postBody);

        if ($data['featured_image_file'] && is_null($data['featured_image_url'])) {
            Storage::disk('image')->delete($path);
        }

        if ($success = $response->successful()) {
            $post = $response->json('data.post');
            WebsitePost::create([
                'post_id' => $post['ID'],
                'post_author' => $post['post_author'],
                'post_title' => $post['post_title'],
                'post_excerpt' => $post['post_excerpt'],
                'post_date' => $post['post_date'],
                'post_content' => $post['post_content'],
                'post_status' => $post['post_status'],
                'post_name' => $post['post_name'],
                'comment_status' => $post['comment_status'],
                'comment_count' => $post['comment_count'],
                'categories' => $post['categories'],
                'tags' => $post['tags'],
                'website_id' => $this->websiteId,
                'meta_description' => $post['meta_description'],
                'meta_focus_keyphrase' => $post['meta_focus_keyphrase'],
                'featured_image_url' => $post['featured_image_url'],
            ]);
        }

        return $success;
    }

    public function update(array $data, string|WebsitePost $post)
    {
        if (!$post instanceof WebsitePost) {
            $post = WebsitePost::find($post);
        }

        $featuredImage = '';

        if ($data['featured_image_url']) {
            $featuredImage = $data['featured_image_url'];
        } elseif ($data['featured_image_file']) {
            $path = $data['featured_image_file']->store('/', 'image');
            $featuredImage = Storage::disk('image')->url($path);
        }

        $postBody = new PostBody([
            'title' => $data['title'],
            'content' => $data['content'],
            'status' => $data['status'],
            'categories' => $data['categories'],
            'tags' => $data['tags'],
            'featured_image' => $featuredImage,
            'meta_slug' => $data['meta_slug'],
            'meta_focus_keyphrase' => $data['meta_focus_keyphrase'],
            'meta_description' => $data['meta_description'],
        ]);

        $response = $this->wordpressPostService->update($postBody, $post->post_id);
        if ($data['featured_image_file'] && is_null($data['featured_image_url'])) {
            Storage::disk('image')->delete($path);
        }

        if ($success = $response->successful()) {
            $postUpdated = $response->json('data.post');
            $post->update([
                'post_id' => $postUpdated['ID'],
                'post_author' => $postUpdated['post_author'],
                'post_title' => $postUpdated['post_title'],
                'post_excerpt' => $postUpdated['post_excerpt'],
                'post_date' => $postUpdated['post_date'],
                'post_content' => $postUpdated['post_content'],
                'post_status' => $postUpdated['post_status'],
                'post_name' => $postUpdated['post_name'],
                'comment_status' => $postUpdated['comment_status'],
                'comment_count' => $postUpdated['comment_count'],
                'categories' => $postUpdated['categories'],
                'tags' => $postUpdated['tags'],
                'website_id' => $this->websiteId,
                'meta_description' => $postUpdated['meta_description'],
                'meta_focus_keyphrase' => $postUpdated['meta_focus_keyphrase'],
                'featured_image_url' => $postUpdated['featured_image_url'],
            ]);
        }

        return $success;
    }

    public function delete(string|WebsitePost $post, bool $force = false)
    {
        if (!$post instanceof WebsitePost) {
            $post = WebsitePost::find($post);
        }

        $response = $this->wordpressPostService->delete($post->post_id, $force);

        if ($success = $response->successful()) {
            if ($force) {
                $post->delete();
            } else {
                $post->update([
                    'post_status' => $response->json('data.post.post_status')
                ]);
            }
        }

        return $success;
    }
}
