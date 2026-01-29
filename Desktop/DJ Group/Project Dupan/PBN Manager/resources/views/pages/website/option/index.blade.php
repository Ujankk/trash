@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Option',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Update Option</div>
                        </div>
                        <form method="POST" action="{{ route('website.option.store', $website) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <h6 class="fw-bold mb-2">General</h3>
                                <div class="mb-3">
                                    <x-input-text name="blogname" value="{{ old('blogname', $options['blogname']) }}" label="Site Title" required />
                                    <x-input-error name="blogname" :messages="$errors->get('blogname')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="blogdescription" value="{{ old('blogdescription', $options['blogdescription']) }}" label="Tagline" required />
                                    <x-input-error name="blogdescription" :messages="$errors->get('blogdescription')" />
                                </div>

                                <h6 class="fw-bold mb-2 mt-5">Appearance</h3>
                                <div class="mb-3">
                                    <x-input-file name="site_icon" />
                                    <x-input-error name="site_icon" :messages="$errors->get('site_icon')" />

                                    @if ($options['site_icon'])
                                        <div class="mt-2">
                                            <img src="{{ $options['site_icon'] }}" class="img-thumbnail" width="50px" alt="">
                                        </div>
                                    @endif
                                </div>

                                <h6 class="fw-bold mb-2 mt-5">Site Connection</h3>
                                @if (isset($options['wpseo']))
                                    <div class="mb-3">
                                        <x-input-text name="wpseo[googleverify]" value="{{ old('wpseo[googleverify]', $options['wpseo']['googleverify']) }}" label="Google" required />
                                        <x-input-error name="wpseo[googleverify]" :messages="$errors->get('wpseo[googleverify]')" />

                                        <small>Get your verification code in <a href="https://search.google.com/search-console/users?hl=en&amp;tid=alternate&amp;siteUrl=http%3A%2F%2Fwordpress.test" target="_blank" rel="noopener noreferrer">Google Search console</a>.</small>
                                    </div>
                                @else
                                    <div class="alert alert-danger" role="alert">
                                        Seems like Yoast SEO plugin not installed on your wordpress!
                                    </div>
                                @endif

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
