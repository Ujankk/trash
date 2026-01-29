<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\Scheduler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Kastanaz\Lutility\Helpers\Response;
use App\Http\Requests\Scheduler\StoreSchedulerRequest;
use App\Http\Requests\Scheduler\UpdateSchedulerRequest;
use App\Http\Requests\Scheduler\DestroySchedulerRequest;
use App\Http\Requests\Scheduler\EditSchedulerRequest;
use App\Models\PostStatus;

class SchedulerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.scheduler.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.scheduler.create', [
            'websites' => Website::get(),
            'postStatus' => PostStatus::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSchedulerRequest $request)
    {
        $data = $request->validated();
        try {
            Scheduler::create($data);
            return Response::route('scheduler.index')->success();
        } catch (\Throwable $th) {
            Log::error($th);
            return Response::back()->error();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EditSchedulerRequest $request, Scheduler $scheduler)
    {
        return view('pages.scheduler.edit', [
            'websites' => Website::get(),
            'scheduler' => $scheduler,
            'postStatus' => PostStatus::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSchedulerRequest $request, Scheduler $scheduler)
    {
        $data = $request->validated();
        try {
            $scheduler->update($data);
        } catch (\Throwable $th) {
            Log::error($th);
            return Response::back()->error();
        }
        return Response::route('scheduler.index')->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroySchedulerRequest $request, Scheduler $scheduler)
    {
        try {
            $scheduler->delete();
            return Response::back()->success();
        } catch (\Throwable $th) {
            Log::error($th);
            return Response::back()->error();
        }
    }
}
