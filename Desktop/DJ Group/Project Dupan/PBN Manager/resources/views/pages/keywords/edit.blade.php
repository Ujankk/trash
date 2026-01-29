@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Keyword',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Edit Keyword</div>
                        </div>
                        <form method="POST" action="{{ route('keywords.update', $keyword) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Name" value="{{ old('name', $keyword->name) }}" required />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="description" />
                                    <textarea name="description" id="description" class="form-control" cols="30" rows="5">{{ old('description', $keyword->description) }}</textarea>
                                    <x-input-error name="description" :messages="$errors->get('description')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="prompt" />
                                    <textarea name="prompt" id="prompt" class="form-control" cols="30" rows="5">{{ old('prompt', $keyword->prompt) }}</textarea>
                                    <x-input-error name="prompt" :messages="$errors->get('prompt')" />
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

