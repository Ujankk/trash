<?php

namespace App\Http\Controllers;

use App\Models\Plugin;
use Illuminate\Http\Request;
use Kastanaz\Lutility\Helpers\Response;
use App\Http\Requests\Plugin\StorePluginRequest;
use App\Http\Requests\Plugin\UpdatePluginRequest;
use Illuminate\Support\Facades\Storage;

class PluginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.plugin.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.plugin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePluginRequest $request)
    {
        $data = $request->validated();

        $plugin = new Plugin([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'external_link' => $data['external_link'],
            'prefer_external' => $data['prefer_external'],
        ]);

        if ($request->has('file')) {
            $fileName = $data['file']->getClientOriginalName();
            $plugin->path = $data['file']->storeAs('/', $fileName, 'plugin');
        }

        $plugin->save();

        return Response::route('plugin.index')->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plugin $plugin)
    {
        return view('pages.plugin.edit', [
            'plugin' => $plugin
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePluginRequest $request, Plugin $plugin)
    {
        $data = $request->validated();

        $update = [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'external_link' => $data['external_link'],
            'prefer_external' => $data['prefer_external'],
        ];

        if ($request->has('file')) {
            Storage::disk('plugin')->delete($plugin->path);
            $fileName = $data['file']->getClientOriginalName();
            $update['path'] = $data['file']->storeAs('/', $fileName, 'plugin');
        }

        $plugin->update($update);

        return Response::route('plugin.index')->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plugin $plugin)
    {
        $plugin->delete();

        return Response::back()->success();
    }
}
