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
                            <div class="card-title">Create User</div>
                        </div>
                        <form method="POST" action="{{ route('website.user.store', $website) }}">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="user_login" value="{{ old('user_login') }}" label="Username" required />
                                    <x-input-error name="user_login" :messages="$errors->get('user_login')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-email name="user_email" value="{{ old('user_email') }}" label="Email" required />
                                    <x-input-error name="user_email" :messages="$errors->get('user_email')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="plain_password" value="{{ old('plain_password') }}" label="Password" required />
                                    <x-input-error name="plain_password" :messages="$errors->get('plain_password')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="user_url" value="{{ old('user_url') }}" label="Website" />
                                    <x-input-error name="user_url" :messages="$errors->get('user_url')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="Role" required />
                                    {{ Form::select('role', $roles->pluck('name', 'slug'), old('role'), ['class' => 'form-control']) }}
                                    <x-input-error name="role" :messages="$errors->get('role')" />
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
