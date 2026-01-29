<?php

namespace App\Http\Controllers;

use App\Http\Requests\Widget\UpdateWidgetRequest;
use App\Http\Requests\Widget\StoreWidgetRequest;
use App\Models\BaseWidget;
use App\Models\Widget;
use Illuminate\Http\Request;
use Kastanaz\Lutility\Helpers\Response;

class WidgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.widget.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.widget.create', [
            'base' => BaseWidget::all(),
            'widgets' => Widget::get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWidgetRequest $request)
    {
        $data = $request->validated();

        Widget::create([
            'name' => $data['name'],
            'format' => array_values($data['format'])
        ]);

        return Response::route('widget.index')->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Widget $widget)
    {
        return view('pages.widget.edit', [
            'base' => BaseWidget::all(),
            'widget' => $widget,
            'widgets' => Widget::get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWidgetRequest $request, Widget $widget)
    {
        $data = $request->validated();

        $widget->update([
            'name' => $data['name'],
            'format' => array_values($data['format'])
        ]);

        return Response::route('widget.index')->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Widget $widget)
    {
        $widget->delete();

        return Response::back()->success();
    }
}
