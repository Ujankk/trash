<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostTag;
use App\Models\Website;
use App\Models\PostStatus;
use App\Models\PostCategory;
use App\Models\Keyword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Kastanaz\Lutility\Helpers\Response;
use Kastanaz\Lutility\Helpers\ApiResponse;
use App\Http\Requests\Post\PushPostRequest;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Services\PostService;

class PostController extends Controller
{
    /**
     * Post Service
     *
     * @var PostService
     */
    public PostService $postService;

    /**
     * Construct
     *
     * @param PostService $postService
     */
    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.post.index', [
            'websites' => Website::all(),
            'postStatus' => PostStatus::get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.post.create', [
            'keywords' => Keyword::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();

        $post = new Post([
            'title' => $data['title'],
            'content' => $data['content'],
            'source' => !empty($data['source']) ? $data['source'] : null,
            'status' => 'review',
            'meta_slug' => $data['meta_slug'] ?? null,
            'meta_focus_keyphrase' => $data['meta_focus_keyphrase'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'keyword_id' => $data['keyword_id'] ?? null,
        ]);

        DB::beginTransaction();
        try {
            $post->categories = PostCategory::bulkCreate($data['categories']);
            $post->tags = PostTag::bulkCreate($data['tags']);

            if ($request->featured_image_url) {
                $post->featured_image_url = $data['featured_image_url'];
            } elseif ($request->featured_image_file) {
                $post->featured_image_file = $data['featured_image_file']->store('/', 'image');
            }

            $post->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            if ($post->featured_image_file) {
                Storage::disk('image')->delete($post->featured_image_file);
            }

            return Response::back()->error();
        }
        return Response::route('post.index')->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('pages.post.edit', [
            'post' => $post,
            'keywords' => Keyword::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $data = $request->validated();

        if ($request->featured_image_url) {
            $post->featured_image_url = $data['featured_image_url'];
        } elseif ($request->featured_image_file) {
            if ($post->featured_image_file) {
                Storage::disk('image')->delete($post->featured_image_file);
            }
            $path = $data['featured_image_file']->store('/', 'image');
            $post->featured_image_file = $path;
        }

        DB::beginTransaction();
        try {
            $post->fill([
                'title' => $data['title'],
                'content' => $data['content'],
                'source' => !empty($data['source']) ? $data['source'] : $post->source,
                'status' => !empty($data['status']) ? $data['status'] : ($post->status ?? 'review'),
                'categories' => PostCategory::bulkCreate($data['categories']),
                'tags' => PostTag::bulkCreate($data['tags']),
                'meta_slug' => $data['meta_slug'] ?? null,
                'meta_focus_keyphrase' => $data['meta_focus_keyphrase'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'keyword_id' => $data['keyword_id'] ?? null,
            ]);

            $post->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            if (isset($path)) {
                Storage::disk('image')->delete($post->featured_image_file);
            }

            return Response::back()->error();
        }
        return Response::route('post.index')->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return Response::back()->success();
    }

    public function push(PushPostRequest $request)
    {
        $data = $request->validated();

        $this->postService->setWebsite($data['websites'])->bulkPush($data['posts'], $data['post_status'], $data['delete_after_push']);

        return ApiResponse::success();
    }

    public function category(Request $request)
    {
        return PostCategory::paginate();
    }

    public function tag(Request $request)
    {
        return PostTag::paginate();
    }
}
