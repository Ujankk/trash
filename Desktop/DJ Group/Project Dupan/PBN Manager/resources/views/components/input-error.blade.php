@props(['messages', 'name'])

@if ($messages)
    <div id="{{ $name }}Help" class="form-text text-danger">
        @foreach ((array) $messages as $message)
            {{ $message }}</li>
        @endforeach
    </div>
@endif
