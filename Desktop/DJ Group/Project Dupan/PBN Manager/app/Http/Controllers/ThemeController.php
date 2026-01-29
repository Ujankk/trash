<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;
use Kastanaz\Lutility\Helpers\Response;
use App\Http\Requests\Theme\StoreThemeRequest;
use App\Http\Requests\Theme\UpdateThemeRequest;
use Illuminate\Support\Facades\Storage;

class ThemeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.theme.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.theme.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreThemeRequest $request)
    {
        $data = $request->validated();

        $theme = new Theme([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'external_link' => $data['external_link'],
            'prefer_external' => $data['prefer_external'],
        ]);

        if ($request->has('file')) {
            $fileName = $data['file']->getClientOriginalName();
            $theme->path = $data['file']->storeAs('/', $fileName, 'theme');
        }

        $theme->save();

        return Response::route('theme.index')->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Theme $theme)
    {
        return view('pages.theme.edit', [
            'theme' => $theme
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateThemeRequest $request, Theme $theme)
    {
        $data = $request->validated();

        $update = [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'external_link' => $data['external_link'],
            'prefer_external' => $data['prefer_external'],
        ];

        if ($request->has('file')) {
            Storage::disk('theme')->delete($theme->path);
            $fileName = $data['file']->getClientOriginalName();
            $update['path'] = $data['file']->storeAs('/', $fileName, 'theme');
        }

        $theme->update($update);

        return Response::route('theme.index')->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Theme $theme)
    {
        $theme->delete();

        return Response::back()->success();
    }
}
