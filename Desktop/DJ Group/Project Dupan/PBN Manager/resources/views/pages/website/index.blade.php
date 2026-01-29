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

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <a href="{{ route('website.create') }}" class="btn btn-md btn-primary">Add New</a>
                            <div class="card-tools"><button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse"><i data-lte-icon="expand" class="bi bi-plus-lg"></i><i data-lte-icon="collapse" class="bi bi-dash-lg"></i></button><button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove"><i class="bi bi-x-lg"></i></button></div>
                        </div>
                        <div class="card-body">
                            @livewire('website.website-table')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modalInstallPlugin" tabindex="-1" aria-labelledby="modalInstallPluginLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalInstallPluginLabel">Install Plugin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @livewire('plugin.plugin-install')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-install-plugin">Install</button>
                    <button type="button" class="btn btn-primary btn-activate-plugin">Activate</button>
                    <button type="button" class="btn btn-primary btn-install-activate-plugin">Install & Activate</button>
                    <button type="button" class="btn btn-primary btn-update-all-plugin">Update All</button>
                    <button type="button" class="btn btn-danger btn-deactivate-plugin">Deactivate</button>
                    <button type="button" class="btn btn-danger btn-delete-plugin">Delete</button>
                    <button type="button" class="btn btn-danger btn-deactivate-delete-plugin">Deactivate & Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalInstallTheme" tabindex="-1" aria-labelledby="modalInstallThemeLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalInstallThemeLabel">Install Theme</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @livewire('theme.theme-install')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-install-theme">Install</button>
                    <button type="button" class="btn btn-primary btn-activate-theme">Activate</button>
                    <button type="button" class="btn btn-primary btn-install-activate-theme">Install & Activate</button>
                    <button type="button" class="btn btn-primary btn-update-all-theme">Update All</button>
                    <button type="button" class="btn btn-danger btn-delete-theme">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalManagePost" tabindex="-1" aria-labelledby="modalManagePostLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalManagePostLabel">Manage Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @livewire('post.post-manager')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-push-post">Push</button>
                    <button type="button" class="btn btn-danger btn-delete-post">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalManageWidget" tabindex="-1" aria-labelledby="modalManageWidgetLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalManageWidgetLabel">Manage Widget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @livewire('widget.widget-manager')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-push-widget">Push</button>
                    <button type="button" class="btn btn-primary btn-import-widget">Import</button>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="website-list-input[]" class="website-list-input">
@endsection

@push('footer')
    <script>
        const modalPlugin = $('#modalInstallPlugin')
        const websiteInputList = document.querySelector('.website-list-input')

        Livewire.on('install-plugin', (data) => {
            websites = data[0]
            websiteInputList.value = websites
            Livewire.dispatch('show-modal')
            modalPlugin.modal('show')
        })

        document.querySelector('.btn-install-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.install-plugin') }}', {
                plugins: plugins,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-activate-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.activate-plugin') }}', {
                plugins: plugins,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-install-activate-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.install-activate-plugin') }}', {
                plugins: plugins,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-deactivate-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.deactivate-plugin') }}', {
                plugins: plugins,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-delete-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.delete-plugin') }}', {
                plugins: plugins,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-deactivate-delete-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.deactivate-delete-plugin') }}', {
                plugins: plugins,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-update-all-plugin').addEventListener('click', (e) => {
            const plugins = JSON.parse(document.querySelector('[name=install-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.update-all-plugin') }}', {
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalPlugin.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })
    </script>

    <script>
        const modalTheme = $('#modalInstallTheme')

        Livewire.on('install-theme', (data) => {
            websites = data[0]
            websiteInputList.value = websites
            Livewire.dispatch('show-modal-theme')
            modalTheme.modal('show')
        })

        document.querySelector('.btn-install-theme').addEventListener('click', (e) => {
            const themes = JSON.parse(document.querySelector('[name=install-themes-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.install-theme') }}', {
                themes: themes,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalTheme.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-activate-theme').addEventListener('click', (e) => {
            const themes = JSON.parse(document.querySelector('[name=install-themes-list-input]').value)
            const activeTheme = document.querySelector('[name=install-theme-active-slug]').value
            const websites = websiteInputList.value.split(",")

            if (activeTheme == '') {
                toastr.error('Please select one theme to activate')
                return
            }

            axios.post('{{ route('website.activate-theme') }}', {
                theme: themes[activeTheme],
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalTheme.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-install-activate-theme').addEventListener('click', (e) => {
            const themes = JSON.parse(document.querySelector('[name=install-themes-list-input]').value)
            const activeTheme = document.querySelector('[name=install-theme-active-slug]').value
            const websites = websiteInputList.value.split(",")

            if (activeTheme == '') {
                toastr.error('Please select one theme to activate')
                return
            }

            axios.post('{{ route('website.install-activate-theme') }}', {
                themes: themes,
                websites: websites,
                active: activeTheme,
            }).then((res) => {
                toastr.success(res.data.message)
                modalTheme.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-delete-theme').addEventListener('click', (e) => {
            const themes = JSON.parse(document.querySelector('[name=install-themes-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.delete-theme') }}', {
                themes: themes,
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalTheme.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-update-all-theme').addEventListener('click', (e) => {
            const themes = JSON.parse(document.querySelector('[name=install-themes-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.update-all-theme') }}', {
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalTheme.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })
    </script>

    <script>
        const modalPost = $('#modalManagePost')

        $('#postSelect').select2({
            tags: true,
            tokenSeparators: [','],
            theme: 'bootstrap-5',
        });

        Livewire.on('manage-post', (data) => {
            websites = data[0]
            websiteInputList.value = websites
            Livewire.dispatch('show-modal-post')
            modalPost.modal('show')
        })

        document.querySelector('.btn-push-post').addEventListener('click', (e) => {
            const posts = JSON.parse(document.querySelector('[name=posts-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.push-post') }}', {
                websites: websites,
                post_status: $('#post_status').val(),
                delete_after_push: $('#delete_after_push').is(':checked'),
                posts: posts
            }).then((res) => {
                toastr.success(res.data.message)
                modalPost.modal('hide')
                Livewire.dispatch('refresh-post-manager')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-delete-post').addEventListener('click', (e) => {
            const posts = JSON.parse(document.querySelector('[name=posts-list-input]').value)
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.delete-post') }}', {
                websites: websites,
                post_status: $('#post_status').val(),
                delete_after_push: $('#delete_after_push').is(':checked'),
                posts: posts,
            }).then((res) => {
                toastr.success(res.data.message)
                modalPost.modal('hide')
                Livewire.dispatch('refresh-post-manager')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })
    </script>

    <script>
        const modalWidget = $('#modalManageWidget')

        Livewire.on('manage-widget', (data) => {
            websites = data[0]
            websiteInputList.value = websites
            Livewire.dispatch('show-modal-widget')
            modalWidget.modal('show')
        })

        document.querySelector('.btn-push-widget').addEventListener('click', (e) => {
            const widget = document.querySelector('[name=widget]').value
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.push-widget') }}', {
                websites: websites,
                widget: widget
            }).then((res) => {
                toastr.success(res.data.message)
                modalWidget.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })

        document.querySelector('.btn-import-widget').addEventListener('click', (e) => {
            const websites = websiteInputList.value.split(",")

            axios.post('{{ route('website.import-widget') }}', {
                websites: websites
            }).then((res) => {
                toastr.success(res.data.message)
                modalWidget.modal('hide')
            }).catch((err) => {
                toastr.error(errorMessage(err))
            })
        })
    </script>
@endpush
