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

                {{-- <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <form><!--begin::Body-->
                                <div class="card-body">
                                    <div class="mb-3"><label for="exampleInputEmail1" class="form-label">Email address</label><input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                        <div id="emailHelp" class="form-text">
                                            We'll never share your email with anyone else.
                                        </div>
                                    </div>
                                    <div class="mb-3"><label for="exampleInputPassword1" class="form-label">Password</label><input type="password" class="form-control" id="exampleInputPassword1"></div>
                                    <div class="input-group mb-3"><input type="file" class="form-control" id="inputGroupFile02"><label class="input-group-text" for="inputGroupFile02">Upload</label></div>
                                    <div class="mb-3 form-check"><input type="checkbox" class="form-check-input" id="exampleCheck1"><label class="form-check-label" for="exampleCheck1">Check me out</label></div>
                                </div><!--end::Body--><!--begin::Footer-->
                                <div class="card-footer"><button type="submit" class="btn btn-primary">Submit</button></div><!--end::Footer-->
                            </form>

                        </div>
                    </div>
                </div> --}}

                <div class="col-md-6">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Create Website</div>
                        </div>
                        <form method="POST" action="{{ route('website.store') }}">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Name website" value="{{ old('name') }}" />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="url" label="URL" placeholder="URL website" value="{{ old('url') }}" />
                                    <x-input-error name="url" :messages="$errors->get('url')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="token" placeholder="Token authentication" value="{{ old('token') }}" />
                                    <x-input-error name="token" :messages="$errors->get('token')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="user_log" placeholder="User Login Username or Password" value="{{ old('user_log') }}" />
                                    <x-input-error name="user_log" :messages="$errors->get('user_log')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="user_pwd" placeholder="User Password" value="{{ old('user_pwd') }}" />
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
