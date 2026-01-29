<?php

namespace App\Http\Controllers;

use App\Models\Website;
use Illuminate\Http\Request;
use App\Services\PostService;
use App\Tasks\PushWidgetTask;
use App\Tasks\DeleteThemeTask;
use App\Tasks\DeletePluginTask;
use App\Tasks\ImportWidgetTask;
use App\Tasks\InstallThemeTask;
use App\Tasks\ActivateThemeTask;
use App\Tasks\InstallPluginTask;
use App\Tasks\ActivatePluginTask;
use App\Tasks\UpdateAllThemeTask;
use Illuminate\Http\JsonResponse;
use App\Tasks\UpdateAllPluginTask;
use App\Tasks\DeactivatePluginTask;
use App\Tasks\InstallActivateThemeTask;
use Kastanaz\Lutility\Helpers\Response;
use App\Tasks\InstallActivatePluginTask;
use App\Tasks\DeactivateDeletePluginTask;
use Kastanaz\Lutility\Helpers\ApiResponse;
use App\Http\Requests\Website\StoreWebsiteRequest;
use App\Http\Requests\Website\UpdateWebsiteRequest;
use App\Http\Requests\Website\PushPostWebsiteRequest;
use App\Http\Requests\Website\PushWidgetWebsiteRequest;
use App\Http\Requests\Website\DeleteThemeWebsiteRequest;
use App\Http\Requests\Website\ImportWidgetWebsiteRequest;
use App\Http\Requests\Website\InstallThemeWebsiteRequest;
use App\Http\Requests\Website\ActivateThemeWebsiteRequest;
use App\Http\Requests\Website\InstallPluginWebsiteRequest;
use App\Http\Requests\Website\UpdateAllThemeWebsiteRequest;
use App\Http\Requests\Website\UpdateAllPluginWebsiteRequest;
use App\Http\Requests\Website\InstallActivateThemeWebsiteRequest;

class WebsiteController extends Controller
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
        return view('pages.website.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.website.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWebsiteRequest $request)
    {
        $data = $request->validated();

        Website::create($data);

        return Response::route('website.index')->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Website $website)
    {
        return view('pages.website.edit', [
            'website' => $website
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWebsiteRequest $request, Website $website)
    {
        $data = $request->validated();

        $website->update($data);

        return Response::route('website.index')->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Website $website)
    {
        $website->delete();

        return Response::back()->success();
    }

    /**
     * Install Plugin
     *
     * @param InstallPluginWebsiteRequest $request
     * @return JsonResponse
     */
    public function installPlugin(InstallPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new InstallPluginTask($data['plugins'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Activate Plugin
     *
     * @param InstallPluginWebsiteRequest $request
     * @return JsonResponse
     */
    public function activatePlugin(InstallPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new ActivatePluginTask($data['plugins'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Install & Activate Plugin
     *
     * @param InstallPluginWebsiteRequest $request
     * @return JsonResponse
     */
    public function installActivatePlugin(InstallPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new InstallActivatePluginTask($data['plugins'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Deactivate Plugin
     *
     * @param InstallPluginWebsiteRequest $request
     * @return JsonResponse
     */
    public function deactivatePlugin(InstallPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new DeactivatePluginTask($data['plugins'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Delete Plugin
     *
     * @param InstallPluginWebsiteRequest $request
     * @return JsonResponse
     */
    public function deletePlugin(InstallPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new DeletePluginTask($data['plugins'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Deactivate & Delete Plugin
     *
     * @param InstallPluginWebsiteRequest $request
     * @return JsonResponse
     */
    public function deactivateDeletePlugin(InstallPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new DeactivateDeletePluginTask($data['plugins'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    public function updateAllPlugin(UpdateAllPluginWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new UpdateAllPluginTask([], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Install Theme
     *
     * @param InstallThemeWebsiteRequest $request
     * @return JsonResponse
     */
    public function installTheme(InstallThemeWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new InstallThemeTask($data['themes'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Activate Theme
     *
     * @param ActivateThemeWebsiteRequest $request
     * @return JsonResponse
     */
    public function activateTheme(ActivateThemeWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new ActivateThemeTask($data['theme'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Install & Activate Theme
     *
     * @param InstallActivateThemeWebsiteRequest $request
     * @return JsonResponse
     */
    public function installActivateTheme(InstallActivateThemeWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new InstallActivateThemeTask(['themes' => $data['themes'], 'active_theme' => $data['active']], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    /**
     * Delete Theme
     *
     * @param DeleteThemeWebsiteRequest $request
     * @return JsonResponse
     */
    public function deleteTheme(DeleteThemeWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new DeleteThemeTask($data['themes'], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    public function updateAllTheme(UpdateAllThemeWebsiteRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new UpdateAllThemeTask([], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    public function pushPost(PushPostWebsiteRequest $request)
    {
        $data = $request->validated();

        $this->postService->setWebsite($data['websites'])->bulkPush($data['posts'], $data['post_status'], $data['delete_after_push']);

        return ApiResponse::success();
    }

    public function deletePost(PushPostWebsiteRequest $request)
    {
        $data = $request->validated();

        $this->postService->setWebsite($data['websites'])->bulkDelete($data['posts'], $data['post_status'], $data['delete_after_push']);

        return ApiResponse::success();
    }

    public function pushWidget(PushWidgetWebsiteRequest $request)
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new PushWidgetTask(['widget' => $data['widget']], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }

    public function importWidget(ImportWidgetWebsiteRequest $request)
    {
        $data = $request->validated();

        foreach ($data['websites'] as $website) {
            $task = new ImportWidgetTask([], Website::class, $website);
            $task->init();
        }

        return ApiResponse::success();
    }
}
