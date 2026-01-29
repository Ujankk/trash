@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'User',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-6">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Update User</div>
                        </div>
                        <form method="POST" action="{{ route('user.update', $user) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Name User" value="{{ $user->name }}" />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-email name="email" placeholder="Email User" value="{{ $user->email }}" />
                                    <x-input-error name="email" :messages="$errors->get('email')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-password name="password" placeholder="Password User" value="{{ old('password') }}" />
                                    <x-input-error name="password" :messages="$errors->get('password')" />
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
