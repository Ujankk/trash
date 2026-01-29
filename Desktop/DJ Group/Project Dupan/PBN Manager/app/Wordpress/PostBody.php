<?php

namespace App\Wordpress;


class PostBody
{
    /**
     * Post Title
     *
     * @var string
     */
    public string $title;

    /**
     * Post Content
     *
     * @var string
     */
    public string $content;

    /**
     * Post Status
     *
     * @var string
     */
    public string $postStatus;

    /**
     * Post Meta Slug
     *
     * @var string|null
     */
    public string|null $metaSlug = null;

    /**
     * Post Category
     *
     * @var array
     */
    public array $categories = [];

    /**
     * Post Tag
     *
     * @var array
     */
    public array $tags = [];

    /**
     * Post Featured Image
     *
     * @var string|null
     */
    public string|null $featuredImage = null;

    /**
     * Post Meta Focus Keyphrase
     *
     * @var string|null
     */
    public string|null $metaFocusKeyphrase = null;

    /**
     * Post Meta Description
     *
     * @var string|null
     */
    public string|null $metaDescription = null;

    /**
     * Construct
     *
     * @param array $body
     */
    public function __construct(array $body)
    {
        $this->title = $body['title'];
        $this->content = $body['content'];
        $this->postStatus = $body['status'];
        $this->metaSlug = $body['meta_slug'] ?? null;
        $this->categories = $body['categories'] ?? [];
        $this->tags = $body['tags'] ?? [];
        $this->featuredImage = $body['featured_image'] ?? null;
        $this->metaFocusKeyphrase = $body['meta_focus_keyphrase'] ?? null;
        $this->metaDescription = $body['meta_description'] ?? null;
    }

    /**
     * Convert the body to array
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'post_status' => $this->postStatus,
            'meta_slug' => $this->metaSlug,
            'categories' => $this->categories,
            'tags' => $this->tags,
            'featured_image' => $this->featuredImage,
            'meta_focus_keyphrase' => $this->metaFocusKeyphrase,
            'meta_description' => $this->metaDescription,
        ];
    }
}
