@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Plugin',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Add Plugin</div>
                        </div>
                        <form method="POST" action="{{ route('plugin.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Plugin name" value="{{ old('name') }}" required />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="slug" placeholder="Plugin slug" value="{{ old('slug') }}" required />
                                    <x-input-error name="slug" :messages="$errors->get('slug')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="file" label="File" required />
                                    <input type="file" name="file" class="form-control">
                                    <x-input-error name="file" :messages="$errors->get('file')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="external_link" placeholder="External link url" value="{{ old('external_link') }}" />
                                    <x-input-error name="external_link" :messages="$errors->get('external_link')" />
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input name="prefer_external" class="form-check-input" type="checkbox" id="prefer_external" value="1" {{ old('prefer_external') ? 'checked' : '' }} >
                                        <x-input-label for="prefer_external" label="Prefer External Link" class="form-check-label" />
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
