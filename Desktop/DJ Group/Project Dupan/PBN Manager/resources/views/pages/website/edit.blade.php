@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Website',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-6">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Edit Website</div>
                        </div>
                        <form method="POST" action="{{ route('website.update', $website) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Name website" value="{{ $website->name }}" required />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="url" label="URL" placeholder="URL website" value="{{ $website->url }}" required />
                                    <x-input-error name="url" :messages="$errors->get('url')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="token" placeholder="Token authentication" value="{{ $website->token }}" required />
                                    <x-input-error name="token" :messages="$errors->get('token')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="user_log" placeholder="User Login Username or Password" value="{{ $website->user_log }}" />
                                    <x-input-error name="user_log" :messages="$errors->get('user_log')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="user_pwd" placeholder="User Password" value="{{ $website->user_pwd }}" />
                                    <x-input-error name="user_pwd" :messages="$errors->get('user_pwd')" />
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
