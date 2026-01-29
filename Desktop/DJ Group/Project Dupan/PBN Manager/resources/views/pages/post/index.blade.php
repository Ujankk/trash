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
            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <a href="{{ route('post.create') }}" class="btn btn-md btn-primary">Add New</a>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            @livewire('post.post-table')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPush" tabindex="-1" aria-labelledby="modalPushLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPushLabel">Push Post to Websites</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="websiteSelect">Websites</label>
                        <x-select name="websites[]" id="websiteSelect" :options="$websites->pluck('name', 'id')" multiple="multiple" />
                    </div>
                    <div class="form-group mt-3">
                        <label for="post_status">Status</label>
                        <x-select name="post_status[]" id="post_status" :options="$postStatus->pluck('name', 'slug')" />
                    </div>
                    <div class="form-group mt-3">
                        <div class="form-check">
                            <input name="delete_after_push" class="form-check-input" type="checkbox" id="delete_after_push" value="1" >
                            <x-input-label for="delete_after_push" label="Delete Post After Push" class="form-check-label" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-push">Push</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('footer')
    <script>
        $(document).ready(function() {
            $('#websiteSelect').select2({
                tags: true,
                tokenSeparators: [','],
                theme: 'bootstrap-5',
            });

            Fancybox.bind('[data-fancybox="gallery"]', {
                //
            });
        });

        let posts = []

        const modal = $('#modalPush')

        Livewire.on('push-website', (data) => {
            posts = data[0]
            modal.modal('show')
        })

        const pushButton = document.querySelector('.btn-push')

        pushButton.addEventListener('click', (e) => {
            const websites = $('#websiteSelect').val();

            console.log(websites, websites.length);

            if (websites.length <= 0) {
                toastr.error('please select atleast 1 website')
                return
            }

            axios.post("{{ route('post.push') }}", {
                websites: websites,
                delete_after_push: $('#delete_after_push').is(':checked'),
                post_status: $('#post_status').val(),
                posts: posts
            }).then((res) => {
                toastr.success(res.data.message)
                modal.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

    </script>
@endpush
