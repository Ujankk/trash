<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PluginUpdaterService;
use Kastanaz\Lutility\Helpers\Response;
use App\Http\Requests\InfoPlugin\StoreInfoPluginRequest;

class InfoPluginController extends Controller
{
    /**
     * Updater Service
     *
     * @var PluginUpdaterService
     */
    protected PluginUpdaterService $service;

    /**
     * Construct
     *
     * @param PluginUpdaterService $service
     */
    public function __construct(PluginUpdaterService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.info-plugin.index', [
            'info' => $this->service->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInfoPluginRequest $request)
    {
        $data = $request->validated();

        $this->service->update($data);

        return Response::back()->success();
    }
}
