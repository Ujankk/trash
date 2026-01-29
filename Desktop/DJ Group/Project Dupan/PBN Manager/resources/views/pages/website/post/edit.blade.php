@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Post',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">

            <form method="POST" action="{{ route('website.post.update', [$website, $post]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Content</div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="title" placeholder="Title post" value="{{ old('title', $post->post_title) }}" required />
                                    <x-input-error name="title" :messages="$errors->get('title')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="status" required />
                                    <x-select name="status" id="status" value="{{ old('status', $post->post_status) }}" :options="$postStatus->pluck('name', 'slug')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="featured_image_file" />
                                    <input type="file" name="featured_image_file" id="featured_image_file" class="form-control">
                                    <x-input-error name="featured_image_file" :messages="$errors->get('featured_image_file')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="featured_image_url" placeholder="URL Image" value="{{ old('featured_image_url', $post->featured_image_url) }}" />
                                    <small class="form-text">INFO: If you fill the URL, image file will be ignored.</small>
                                    <x-input-error name="featured_image_url" :messages="$errors->get('featured_image_url')" />
                                </div>
                                @if ($post->featured_image_url)
                                    <div class="mb-5 w-50">
                                        <img src="{{ $post->featured_image_url }}" class="img img-thumbnail" alt="">
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <x-input-label for="categories" />
                                    {{ Form::select('categories[]',  $post->getCategoryOptions(), $post->categories, ['id' => 'categorySelect2', 'class' => 'form-control', 'multiple' => 'multiple']) }}
                                    <small class="form-text">INFO: use comma (,) as separator for each category</small>
                                    <x-input-error name="categories" :messages="$errors->get('categories')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="tags" />
                                    {{ Form::select('tags[]', $post->getTagOptions(), $post->tags, ['id' => 'tagSelect2', 'class' => 'form-control', 'multiple' => 'multiple']) }}
                                    <small class="form-text">INFO: use comma (,) as separator for each tag</small>
                                    <x-input-error name="tags" :messages="$errors->get('tags')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="content" required />
                                    <textarea name="content" id="content" class="form-control" cols="30" rows="10">{{ old('content', $post->post_content) }}</textarea>
                                    <x-input-error name="content" :messages="$errors->get('content')" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="row">
                            <div class="col-12">
                                <div class="card card-primary card-outline mb-4">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <x-input-label for="reference" />
                                            <x-select name="reference" id="reference" optionValue="id" optionLabel="name" :options="[$website]" :value="$website->id" disabled />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card card-primary card-outline mb-4">
                                    <div class="card-header">
                                        <div class="card-title">Meta</div>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <x-input-text name="meta_slug" placeholder="Slug" value="{{ old('meta_slug', $post->post_name) }}" />
                                            <x-input-error name="meta_slug" :messages="$errors->get('meta_slug')" />
                                        </div>
                                        <div class="mb-3">
                                            <x-input-text name="meta_focus_keyphrase" placeholder="Fokus Keyphrase" value="{{ old('meta_focus_keyphrase', $post->meta_focus_keyphrase) }}" />
                                            <x-input-error name="meta_focus_keyphrase" :messages="$errors->get('meta_focus_keyphrase')" />
                                        </div>
                                        <div class="mb-3">
                                            <x-input-label for="meta_description" />
                                            <textarea name="meta_description" id="meta_description" class="form-control" cols="30" rows="5">{{ old('meta_description', $post->meta_description) }}</textarea>
                                            <x-input-error name="meta_description" :messages="$errors->get('meta_description')" />
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection

@push('footer')
    <link href="{{ asset('assets/vendor/summernote/summernote-lite.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/vendor/summernote/summernote-lite.js') }}"></script>
    <script>
        $(document).ready(function() {
            const website = '{{ $website->id }}'

            $('#content').summernote({
                height: 500
            });

            let taxonomies = {}
            axios.get('{{ route('ajax.taxonomy') }}', { params: { website: website } }).then((res) => {
                const data = res.data.data
                taxonomies = data
                $('#tagSelect2').trigger('change')
            })

            const localCategoryTags = [];
            $('#categorySelect2').select2({
                tags: true,
                tokenSeparators: [','],
                theme: 'bootstrap-5',
                data: localCategoryTags,
                createTag: function(params) {
                    const term = $.trim(params.term);
                    if (term === '') {
                        return null;
                    }
                    return {
                        id: term,
                        text: term,
                        newTag: true
                    };
                },
                insertTag: function (data, tag) {
                    data.push(tag);
                },
                ajax: {
                    url: '{{ route('post.category') }}',
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        const response = [];

                        data.data.forEach(function(tag) {
                            if (tag.newTag) {
                                localTagTags.push(tag);
                            }

                            response.push({
                                id: tag.slug,
                                text: tag.name
                            })
                        });

                        return {
                            results: response
                        };
                    }
                }
            });

            const localTagTags = [];
            $('#tagSelect2').select2({
                tags: true,
                tokenSeparators: [','],
                theme: 'bootstrap-5',
                data: localTagTags,
                templateSelection: function(state) {
                    if (!state.id) {
                        return state.text;
                    }
                    const tag = taxonomies.tags?.find(obj => obj.name === state.text)
                    if (tag) {
                        let $state = $('<span><span></span></span>');
                        $state.find('span').text(`${state.text} (${tag.count})`).css('color', 'red')
                        return $state
                    }
                    return state.text
                },
                createTag: function(params) {
                    const term = $.trim(params.term);
                    if (term === '') {
                        return null;
                    }
                    return {
                        id: term,
                        text: term,
                        newTag: true
                    };
                },
                insertTag: function (data, tag) {
                    data.push(tag);
                },
                ajax: {
                    url: '{{ route('post.tag') }}',
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        const response = [];

                        data.data.forEach(function(tag) {
                            if (tag.newTag) {
                                localTagTags.push(tag);
                            }

                            response.push({
                                id: tag.slug,
                                text: tag.name
                            })
                        });

                        return {
                            results: response
                        };
                    }
                }
            });
        })
    </script>
@endpush
