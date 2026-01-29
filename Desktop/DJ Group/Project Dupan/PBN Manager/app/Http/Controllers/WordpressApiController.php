<?php

namespace App\Http\Controllers;

use App\Services\WordpressApiService;
use Illuminate\Http\Request;
use Kastanaz\Lutility\Helpers\ApiResponse;

class WordpressApiController extends Controller
{
    protected $wordpressApiService;

    public function __construct()
    {
        $this->wordpressApiService = new WordpressApiService;
    }

    public function plugin(Request $request) : \Illuminate\Http\JsonResponse
    {
        dd($this->wordpressApiService->getPlugins());
        return ApiResponse::success();
    }
}
