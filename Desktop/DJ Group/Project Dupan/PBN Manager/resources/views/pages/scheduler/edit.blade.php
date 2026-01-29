@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Scheduler',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Edit Scheduler</div>
                        </div>
                        <form method="POST" action="{{ route('scheduler.update', $scheduler) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" placeholder="Name" value="{{ old('name', $scheduler->name) }}" required />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-text name="quota" type="number" placeholder="Kuota" value="{{ old('quota', $scheduler->quota) }}" required />
                                    <small class="form-text">Berapa kali konten akan di push</small>
                                    <x-input-error name="quota" :messages="$errors->get('quota')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="website_ids" label="Websites" required />
                                    {{ Form::select('website_ids[]', $websites->pluck('name', 'id'), old('website_ids', $scheduler->website_ids ?? []), ['class' => 'form-control', 'id' => 'websiteIds', 'multiple' => 'multiple']) }}
                                    <small class="form-text">Pilih satu atau lebih website/domain</small>
                                    <x-input-error name="website_ids" :messages="$errors->get('website_ids')" />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="postId" label="Post" required />
                                    {{ Form::select('post_id', [$scheduler->post_id => $scheduler->post->title], $scheduler->post_id, ['class' => 'form-control', 'id' => 'postId']) }}
                                    <x-input-error name="post_id" :messages="$errors->get('post_id')" />
                                </div>

                                <div class="mb-3">
                                    <label for="post_status">Post Status</label>
                                    {{ Form::select('post_status', $postStatus->pluck('name', 'slug'), $scheduler->post_status, ['class' => 'form-control']) }}
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        {{ Form::checkbox('delete_after', true, $scheduler->delete_after, ['class' => 'form-check-input', 'id' => 'delete_after']) }}
                                        <x-input-label for="delete_after" label="Delete Post After Complete?" class="form-check-label" />
                                        <x-input-error name="delete_after" :messages="$errors->get('delete_after')" />
                                    </div>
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
    <script>
        $(function() {
            $('#websiteIds').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih website/domain',
                allowClear: true
            });

            $('#postId').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih post',
                allowClear: true,
                ajax: {
                    url: "{{ route('ajax.post') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        const response = [];

                        data.data.forEach(function(element) {
                            response.push({
                                id: element.id,
                                text: element.title
                            })
                        });

                        return {
                            results: response
                        };
                    }
                }
            });

            // Pastikan form submit dengan benar
            $('form').on('submit', function(e) {
                // Pastikan post_id terisi
                if (!$('#postId').val()) {
                    e.preventDefault();
                    alert('Please select a post');
                    return false;
                }
                
                // Pastikan website_ids terisi
                if (!$('#websiteIds').val() || $('#websiteIds').val().length === 0) {
                    e.preventDefault();
                    alert('Please select at least one website');
                    return false;
                }
            });
        })

    </script>
@endpush
