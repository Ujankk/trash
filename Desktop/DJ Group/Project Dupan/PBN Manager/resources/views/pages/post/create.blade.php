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
            <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">

                    <div class="col-md-8">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Content</div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="title" placeholder="Title post" value="{{ old('title') }}" required />
                                    <x-input-error name="title" :messages="$errors->get('title')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="featured_image_file" />
                                    <input type="file" name="featured_image_file" id="featured_image_file" class="form-control">
                                    <x-input-error name="featured_image_file" :messages="$errors->get('featured_image_file')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="featured_image_url" placeholder="URL Image" value="{{ old('featured_image_url') }}" />
                                    <small class="form-text">INFO: If you fill the URL, image file will be ignored.</small>
                                    <x-input-error name="featured_image_url" :messages="$errors->get('featured_image_url')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="categories" />
                                    <x-select name="categories[]" id="categorySelect2" multiple="multiple" />
                                    <small class="form-text">INFO: use comma (,) as separator for each category</small>
                                    <x-input-error name="categories" :messages="$errors->get('categories')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="tags" />
                                    <x-select name="tags[]" id="tagSelect2" multiple="multiple" />
                                    <small class="form-text">INFO: use comma (,) as separator for each tag</small>
                                    <x-input-error name="tags" :messages="$errors->get('tags')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="content" required />
                                    <textarea name="content" id="content" class="form-control" cols="30" rows="10">{{ old('content') }}</textarea>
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
                                            <x-select name="reference" id="reference" />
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
                                            <x-input-label for="source" />
                                            {{ Form::select('source', ['' => 'Pilih Sumber', 'AI' => 'AI', 'Manual' => 'Manual'], old('source'), ['class' => 'form-control']) }}
                                            <x-input-error name="source" :messages="$errors->get('source')" />
                                        </div>
                                        <div class="mb-3">
                                            <x-input-text name="meta_slug" placeholder="Slug" value="{{ old('meta_slug') }}" />
                                            <x-input-error name="meta_slug" :messages="$errors->get('meta_slug')" />
                                        </div>
                                        <div class="mb-3">
                                            <x-input-text name="meta_focus_keyphrase" placeholder="Fokus Keyphrase" value="{{ old('meta_focus_keyphrase') }}" />
                                            <x-input-error name="meta_focus_keyphrase" :messages="$errors->get('meta_focus_keyphrase')" />
                                        </div>
                                        <div class="mb-3">
                                            <x-input-label for="keyword_id" />
                                            {{ Form::select('keyword_id', ['' => 'Pilih Keyword'] + $keywords->pluck('name', 'id')->toArray(), old('keyword_id'), ['class' => 'form-control']) }}
                                            <x-input-error name="keyword_id" :messages="$errors->get('keyword_id')" />
                                        </div>
                                        <div class="mb-3">
                                            <x-input-label for="meta_description" />
                                            <textarea name="meta_description" id="meta_description" class="form-control" cols="30" rows="5">{{ old('meta_description') }}</textarea>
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
            const inputTitle = document.querySelector('input[name=title]')
            const inputMetaSlug = document.querySelector('input[name=meta_slug]')

            const showResult = (data) => {
                if (parseInt(data.title) > 0) {
                    inputTitle.style.color = 'red'
                } else {
                    inputTitle.style.color = 'black'
                }

                if (parseInt(data.slug) > 0) {
                    inputMetaSlug.style.color = 'red'
                } else {
                    inputMetaSlug.style.color = 'black'
                }
            }

            const checkMeta = (title, slug) => {
                axios.post("{{ route('ajax.wp-post') }}", {
                    slug: slug,
                    title: title,
                    website: $('#reference').val()
                }).then((res) => {
                    showResult(res.data.data)
                })
            }

            inputTitle.addEventListener('blur', (e) => {
                if ($('#reference').val()) {
                    checkMeta(inputTitle.value, inputMetaSlug.value)
                }
            })

            inputMetaSlug.addEventListener('change', (e) => {
                if ($('#reference').val()) {
                    checkMeta(inputTitle.value, inputMetaSlug.value)
                }
            })

            $('#content').summernote({
                height: 500
            });

            $('#reference').select2({
                tags: true,
                tokenSeparators: [','],
                theme: 'bootstrap-5',
                ajax: {
                    url: "{{ route('ajax.website') }}",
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
                            response.push({
                                id: tag.id,
                                text: tag.name
                            })
                        })
                        return {
                            results: response
                        };
                    }
                }
            });

            let taxonomies = {}
            $('#reference').on('change', function(e) {
                const website = e.target.value
                axios.get("{{ route('ajax.taxonomy') }}", { params: { website: website } }).then((res) => {
                    const data = res.data.data
                    taxonomies = data
                })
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
                    url: "{{ route('post.category') }}",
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
                    url: "{{ route('post.tag') }}",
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
