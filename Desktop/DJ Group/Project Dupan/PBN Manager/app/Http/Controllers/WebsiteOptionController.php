<?php

namespace App\Http\Controllers;

use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Services\WordpressOptionService;
use Illuminate\Support\Facades\Storage;
use Kastanaz\Lutility\Helpers\Response;

class WebsiteOptionController extends Controller
{
    /**
     * Wordpress Option Service
     *
     * @var WordpressOptionService
     */
    protected WordpressOptionService $service;

    /**
     * Website ID
     *
     * @var string
     */
    protected string $websiteId;

    /**
     * Construct
     *
     * @param WordpressOptionService $service
     */
    public function __construct()
    {
        $this->websiteId = Route::current()->parameter('website');
        $this->service = new WordpressOptionService($this->websiteId);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Website $website)
    {
        $options = $this->service->list()->json('data');
        return view('pages.website.option.index', [
            'website' => $website,
            'options' => $options
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Website $website)
    {
        $data = [
            'blogname' => $request->blogname,
            'blogdescription' => $request->blogdescription,
            'wpseo' => $request->wpseo,
        ];

        if ($request->site_icon) {
            if ($website->site_icon) {
                Storage::disk('public')->delete($website->site_icon);
            }

            $filePath = $request->site_icon->store('/', 'public');
            $data['site_icon'] = Storage::disk('public')->url($filePath);

            $website->update(['site_icon' => $filePath]);
        }

        $response = $this->service->update($data);

        return Response::back()->success();
    }
}
