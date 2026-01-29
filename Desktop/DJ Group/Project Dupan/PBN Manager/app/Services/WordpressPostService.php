<?php

namespace App\Services;

use App\Models\Website;
use App\Wordpress\PostBody;
use App\Wordpress\HttpClient;
use Illuminate\Http\Client\Response;

class WordpressPostService
{
    /**
     * Website Instance
     *
     * @var Website
     */
    protected Website $website;

    /**
     * HTTP client wordpress instance
     *
     * @var HttpClient
     */
    protected HttpClient $httpClient;

    /**
     * Constructor
     *
     * @param string $websiteId
     */
    public function __construct(string $websiteId)
    {
        $this->website = Website::find($websiteId);
        $this->httpClient = new HttpClient($this->website);
    }

    /**
     * Get Post
     *
     * @return Response
     */
    public function list(array $param = []): Response
    {
        return $this->httpClient->getHttp()->get('wp-json/pbn/v1/post', $param);
    }

    public function count(array $param = []): Response
    {
        return $this->httpClient->getHttp()->get('wp-json/pbn/v1/post/count', $param);
    }

    /**
     * Push post
     *
     * @param array $posts
     * @return \Illuminate\Http\Client\Response
     */
    public function push(array|PostBody $posts): \Illuminate\Http\Client\Response
    {
        if ($posts instanceof PostBody) {
            $posts = $posts->toArray();
        }

        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/post', [
            'posts' => $posts,
        ]);
    }

    public function update(array|PostBody $posts, $id)
    {
        if ($posts instanceof PostBody) {
            $posts = $posts->toArray();
        }

        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/post/update', [
            'id' => $id,
            'post' => $posts,
        ]);
    }

    public function delete($posts, bool $force = false)
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/post/delete', [
            'posts' => $posts,
            'force' => $force
        ]);
    }
}
