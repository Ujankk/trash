<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kastanaz\Lutility\Helpers\Response;
use App\Models\Keyword;
use App\Models\Website;
use App\Models\PostStatus;

class KeywordsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.keywords.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.keywords.create', [
            'websites' => Website::get(),
            'postStatus' => PostStatus::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prompt' => 'nullable|string',
        ]);

        Keyword::create($validated);

        return Response::route('keywords.index')->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Keyword $keyword)
    {
        return view('pages.keywords.edit', [
            'keyword' => $keyword,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Keyword $keyword)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prompt' => 'nullable|string',
        ]);

        $keyword->update($validated);

        return Response::route('keywords.index')->success();
    }

    public function destroy(Keyword $keyword)
    {
        $keyword->delete();

        return Response::back()->success();
    }
}