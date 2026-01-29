@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Widget',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Edit Widget</div>
                        </div>
                        <form method="POST" action="{{ route('widget.update', $widget) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <x-input-text name="name" value="{{ old('name', $widget->name) }}" />
                                    <x-input-error name="name" :messages="$errors->get('name')" />
                                </div>

                                <div class="mb-3">
                                    <div class="input-group mb-3">
                                        {{ Form::select('base_widget', $base->pluck('title', 'name'), null, ['class' => 'form-control', 'aria-describedby' => 'widget-addon']) }}
                                        <button type="button" class="input-group-text btn btn-primary add-widget" id="widget-addon">Add Widget</button>
                                    </div>
                                </div>

                                <div class="timeline-body widget-maker p-3" style="min-height: 400px; border: 1px solid black;"></div>
                                <x-input-error name="format" :messages="$errors->get('format')" />
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="input-group mb-3">
                                    {{ Form::select('widget', $widgets->pluck('name', 'id'), null, ['class' => 'form-control', 'aria-describedby' => 'widget-apply-addon']) }}
                                    <button type="button" class="input-group-text btn btn-primary apply-widget" id="widget-apply-addon">Apply Widget</button>
                                </div>
                            </div>
                        </div>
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
        const baseWidgets = @json($base)

        const curentWidget = @json($widget)

        const listWidgets = @json($widgets->keyBy('id'))

        const addWidgetBtn = document.querySelector('button.add-widget')
        const applyWidgetBtn = document.querySelector('button.apply-widget')
        const widgetContainer = document.querySelector('.widget-maker')
        const baseWidget = document.querySelector('[name=base_widget]')
        const listWidget = document.querySelector('[name=widget]')
        const nameInput = document.querySelector('[name=name]')

        let widgets = []

        curentWidget.format.forEach(element => {
            const selectedWidget = baseWidgets.find(obj => obj.name === element.name)
            const index = widgets.push(selectedWidget)
            appendWidget(selectedWidget, index - 1, element)
        })

        addWidgetBtn.addEventListener('click', (e) => {
            const name = baseWidget.value
            const selectedWidget = baseWidgets.find(obj => obj.name === name)
            const index = widgets.push(selectedWidget)
            appendWidget(selectedWidget, index - 1)
        })

        applyWidgetBtn.addEventListener('click', e => {
            const widget = listWidgets[listWidget.value]

            widgetContainer.innerHTML = ''
            widgets = []

            widget.format.forEach(element => {
                const selectedWidget = baseWidgets.find(obj => obj.name === element.name)
                const index = widgets.push(selectedWidget)
                appendWidget(selectedWidget, index - 1, element)
            })
        })

        function createWidget(widget, key, property = {}) {
            let html = ''
            switch (widget.name) {
                case 'widget_block':
                    html = `
                        <div class="card card-primary card-outline mb-4 card-${widget.id}-${key}">
                            <div class="card-header">
                                <div class="card-title">${widget.title}</div>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool btn-remove-${widget.id}-${key}" data-lte-toggle="card-remove" data-key="${key}" data-name="${widget.name}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <textarea name="format[${key}][content]" class="form-control" rows="5">${property.content ?? ''}</textarea>
                                </div>
                                <input name="format[${key}][name]" type="hidden" value="${widget.name}">
                            </div>
                        </div>
                    `
                    break
                case 'widget_text':
                    html = `
                        <div class="card card-primary card-outline mb-4 card-${widget.id}-${key}">
                            <div class="card-header">
                                <div class="card-title">${widget.title}</div>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool btn-remove-${widget.id}-${key}" data-lte-toggle="card-remove" data-key="${key}" data-name="${widget.name}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <input name="format[${key}][title]" type="text" class="form-control" value="${property.title ?? ''}">
                                </div>
                                <div class="mb-3">
                                    <textarea name="format[${key}][text]" class="form-control" id="text-${widget.id}-${key}">${property.text ?? ''}</textarea>
                                </div>
                                <input name="format[${key}][name]" type="hidden" value="${widget.name}">
                            </div>
                        </div>
                    `
                    break;
                default:
                    html = `
                        <div class="card card-primary card-outline mb-4 card-${widget.id}-${key}">
                            <div class="card-header">
                                <div class="card-title">${widget.title}</div>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool btn-remove-${widget.id}-${key}" data-lte-toggle="card-remove" data-key="${key}" data-name="${widget.name}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <input name="format[${key}][title]" type="text" class="form-control" value="${property.title ?? ''}">
                                </div>
                                <input name="format[${key}][name]" type="hidden" value="${widget.name}">
                            </div>
                        </div>
                    `
                    break;
            }
            return html
        }

        function appendWidget(element, key, property = {}) {
            const widget = createWidget(element, key, property)
            widgetContainer.insertAdjacentHTML('beforeend', widget)

            if (element.name == 'widget_text') {
                const id = `text-${element.id}-${key}`;
                $(`#${id}`).summernote({
                    height: 200
                });
            }

            document.querySelector(`.btn-remove-${element.id}-${key}`).addEventListener('click', (e) => {
                delete widgets[parseInt(key)]
                document.querySelector(`.card-${element.id}-${key}`).remove()
            })
        }
    </script>
@endpush
