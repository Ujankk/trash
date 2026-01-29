<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\PostStatus;
use App\Models\WebsitePost;
use Illuminate\Http\Request;
use App\Services\WebsitePostService;
use Illuminate\Support\Facades\Route;
use App\Services\WordpressPostService;
use Kastanaz\Lutility\Helpers\Response;
use App\Http\Requests\Website\Post\StoreWebsitePostRequest;
use App\Http\Requests\Website\Post\UpdateWebsitePostRequest;

class WebsitePostController extends Controller
{
    /**
     * Wordpress User Service
     *
     * @var WordpressPostService
     */
    protected WordpressPostService $wordpressPostService;

    /**
     * Website Post Service
     *
     * @var WebsitePostService
     */
    protected WebsitePostService $websitePostService;

    /**
     * Website ID
     *
     * @var string
     */
    protected string $websiteId;

    /**
     * Construct
     */
    public function __construct()
    {
        if (Route::current()->parameter('website')) {
            $this->websiteId = Route::current()->parameter('website');
            $this->wordpressPostService = new WordpressPostService($this->websiteId);
            $this->websitePostService = new WebsitePostService($this->websiteId);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Website $website)
    {
        return view('pages.website.post.index', [
            'website' => $website,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Website $website)
    {
        return view('pages.website.post.create', [
            'website' => $website,
            'postStatus' => PostStatus::get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWebsitePostRequest $request, Website $website)
    {
        $data = $request->validated();

        $this->websitePostService->create($data);

        return Response::route('website.post.index', $website->id)->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Website $website, WebsitePost $post)
    {
        return view('pages.website.post.edit', [
            'website' => $website,
            'post' => $post,
            'postStatus' => PostStatus::get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWebsitePostRequest $request, Website $website, WebsitePost $post)
    {
        $data = $request->validated();

        $this->websitePostService->update($data, $post);

        return Response::route('website.post.index', $website->id)->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Website $website, WebsitePost $post)
    {
        $this->websitePostService->delete($post->id, $request->force == 1);

        return Response::back()->success();
    }

    public function sync(Website $website)
    {
        $response = $this->wordpressPostService->list();

        $dataIds = [];

        foreach ($response->json() as $post) {
            $result = WebsitePost::updateOrCreate([
                'post_id' => $post['ID'],
                'website_id' => $website->id
            ], [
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
                'meta_description' => $post['meta_description'],
                'meta_focus_keyphrase' => $post['meta_focus_keyphrase'],
                'featured_image_url' => $post['featured_image_url'],
            ]);

            $dataIds[] = $result->post_id;
        }

        $website->posts()->whereNotIn('post_id', $dataIds)->delete();

        return Response::back()->success();
    }
}
