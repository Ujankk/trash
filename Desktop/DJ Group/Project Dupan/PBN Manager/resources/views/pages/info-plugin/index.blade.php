@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Info Plugin',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Info Plugin</div>
                        </div>
                        <form method="POST" action="{{ route('info-plugin.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Plugin name" value="{{ old('name', $info->name) }}" required />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="Plugin" required />
                                    <input type="file" name="plugin" id="plugin" class="form-control">
                                    <x-input-error name="plugin" :messages="$errors->get('plugin')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="slug" placeholder="Slug" value="{{ old('slug', $info->slug) }}" required />
                                    <x-input-error name="slug" :messages="$errors->get('slug')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="author" placeholder="Author" value="{{ old('author', $info->author) }}" required />
                                    <x-input-error name="author" :messages="$errors->get('author')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="author_profile" placeholder="Author Profile" value="{{ old('author_profile', $info->author_profile) }}" required />
                                    <x-input-error name="author_profile" :messages="$errors->get('author_profile')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="version" placeholder="Version" value="{{ old('version', $info->version) }}" required />
                                    <x-input-error name="version" :messages="$errors->get('version')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="requires" placeholder="Required Wordpress Version" value="{{ old('requires', $info->requires) }}" required />
                                    <x-input-error name="requires" :messages="$errors->get('requires')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="tested" placeholder="Tested Wordpress Version" value="{{ old('tested', $info->tested) }}" required />
                                    <x-input-error name="tested" :messages="$errors->get('tested')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="requires_php" placeholder="Required PHP Version" value="{{ old('requires_php', $info->requires_php) }}" required />
                                    <x-input-error name="requires_php" :messages="$errors->get('requires_php')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-date name="last_updated" placeholder="Last Updated" value="{{ old('last_updated', date('Y-m-d', strtotime($info->last_updated))) }}" required />
                                    <x-input-error name="last_updated" :messages="$errors->get('last_updated')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="description" required />
                                    <textarea name="sections[description]" id="description" class="form-control summernote" cols="30" rows="10">{{ old('description', $info->sections->description) }}</textarea>
                                    <x-input-error name="sections[description]" :messages="$errors->get('sections[description]')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="installation" required />
                                    <textarea name="sections[installation]" id="installation" class="form-control summernote" cols="30" rows="10">{{ old('installation', $info->sections->installation) }}</textarea>
                                    <x-input-error name="sections[installation]" :messages="$errors->get('sections[installation]')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="changelog" required />
                                    <textarea name="sections[changelog]" id="changelog" class="form-control summernote" cols="30" rows="10">{{ old('changelog', $info->sections->changelog) }}</textarea>
                                    <x-input-error name="sections[changelog]" :messages="$errors->get('sections[changelog]')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="Banner Low" required />
                                    <input type="file" name="banners[low]" id="banners_low" class="form-control">
                                    <x-input-error name="banners[low]" :messages="$errors->get('banners[low]')" />

                                    @if ($info->banners->low)
                                        <div class="mt-2">
                                            <img src="{{ $info->banners->low }}" class="img-thumbnail" width="250px" alt="">
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="Banner High" required />
                                    <input type="file" name="banners[high]" id="banners_high" class="form-control">
                                    <x-input-error name="banners[high]" :messages="$errors->get('banners[high]')" />

                                    @if ($info->banners->high)
                                        <div class="mt-2">
                                            <img src="{{ $info->banners->high }}" class="img-thumbnail" width="250px" alt="">
                                        </div>
                                    @endif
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

@push('footer')
    <link href="{{ asset('assets/vendor/summernote/summernote-lite.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/vendor/summernote/summernote-lite.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200
            });
        });
    </script>
@endpush
