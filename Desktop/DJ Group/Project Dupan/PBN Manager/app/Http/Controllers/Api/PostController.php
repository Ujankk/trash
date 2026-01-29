<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use App\Models\Keyword;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePostRequest;

/**
 * @group Post Management
 * 
 * API endpoints for managing posts. All endpoints require API key authentication via X-API-KEY header.
 */
class PostController extends Controller
{
    /**
     * Create a new post
     * 
     * Create a new post with content from external source. The post will automatically be marked with source "AI" and status "review".
     * 
     * @bodyParam content string required The content/body of the post. Example: This is the main content of the article...
     * @bodyParam title string optional The title of the post. If not provided, will be auto-generated from content. Example: My Article Title
     * @bodyParam meta_slug string optional SEO-friendly slug for the post. Example: my-article-title
     * @bodyParam meta_focus_keyphrase string optional Focus keyphrase for SEO. Example: article keyword
     * @bodyParam meta_description string optional Meta description for SEO. Example: This is a meta description
     * @bodyParam featured_image_url string optional URL of the featured image. Must be a valid URL. Example: https://example.com/image.jpg
     * @bodyParam keyword string optional Name of the keyword from keywords table. Example: My Keyword
     * 
     * @response 201 {
     *   "success": true,
     *   "message": "Post created successfully",
     *   "data": {
     *     "id": "550e8400-e29b-41d4-a716-446655440000",
     *     "title": "My Article Title",
     *     "content": "This is the main content of the article...",
     *     "source": "AI",
     *     "status": "review",
     *     "created_at": "2026-01-28 10:00:00"
     *   }
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Invalid API key."
     * }
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "content": [
     *       "Content is required"
     *     ]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Failed to create post",
     *   "error": "Internal server error"
     * }
     * 
     * @param StorePostRequest $request
     * @return JsonResponse
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        try {
            // Generate title from content if not provided
            $title = $request->title;
            if (!$title) {
                // Ambil beberapa kata pertama dari content sebagai title
                $content = strip_tags($request->content);
                $title = Str::limit($content, 100);
            }

            // Resolve keyword_id dari nama keyword jika dikirim (nama sudah divalidasi exists:keywords,name)
            $keywordId = $request->filled('keyword')
                ? Keyword::where('name', $request->keyword)->value('id')
                : null;

            // Create post dengan source = "AI"
            $post = Post::create([
                'title' => $title,
                'content' => $request->content,
                'source' => 'AI', // Otomatis set ke AI
                'status' => 'review', // Default status review
                'meta_slug' => $request->meta_slug,
                'meta_focus_keyphrase' => $request->meta_focus_keyphrase,
                'meta_description' => $request->meta_description,
                'featured_image_url' => $request->featured_image_url,
                'keyword_id' => $keywordId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Post created successfully',
                'data' => [
                    'id' => $post->id,
                    'title' => $post->title,
                    'content' => Str::limit($post->content, 100), // Preview content
                    'source' => $post->source,
                    'status' => $post->status,
                    'created_at' => $post->created_at->toDateTimeString(),
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create post',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
