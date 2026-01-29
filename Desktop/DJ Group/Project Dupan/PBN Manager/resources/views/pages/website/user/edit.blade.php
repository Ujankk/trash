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
                        <form method="POST" action="{{ route('website.user.update', [$website, $user]) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-email name="user_email" value="{{$user->user_email }}" label="Email" required />
                                    <x-input-error name="user_email" :messages="$errors->get('user_email')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="plain_password" value="{{ $user->plain_password }}" label="Password" required />
                                    <x-input-error name="plain_password" :messages="$errors->get('plain_password')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="user_url" value="{{ $user->user_url }}" label="Website" />
                                    <x-input-error name="user_url" :messages="$errors->get('user_url')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="Role" required />
                                    {{ Form::select('role', $roles->pluck('name', 'slug'), $user->roles[0], ['class' => 'form-control']) }}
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
