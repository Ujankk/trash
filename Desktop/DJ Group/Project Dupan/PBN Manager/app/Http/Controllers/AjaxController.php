<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Website;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\WordpressPostService;
use App\Services\WordpressTaxonomyService;
use Kastanaz\Lutility\Helpers\ApiResponse;

class AjaxController extends Controller
{
    public function post(Request $request)
    {
        return Post::paginate();
    }

    public function website(Request $request)
    {
        return Website::when($request->search, function($query, $value) {
            return $query->where('name', 'LIKE', '%' . $value . '%')->orWhere('url', 'LIKE', '%' . $value . '%');
        })->paginate();
    }

    public function taxonomy(Request $request)
    {
        $service = new WordpressTaxonomyService($request->website);

        $response = $service->get();

        return ApiResponse::success('', $response->json('data'));
    }

    public function slug(Request $request)
    {
        return ApiResponse::success('', [
            'slug' => Str::slug($request->slug)
        ]);
    }

    public function wpPost(Request $request)
    {
        $service = new WordpressPostService($request->website);
        $response = $service->count([
            'slug' => $request->slug,
            'title' => $request->title,
        ]);

        return ApiResponse::success('', $response->json('data'));
    }
}
