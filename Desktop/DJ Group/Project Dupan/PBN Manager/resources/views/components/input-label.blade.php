@props(['for', 'label', 'required' => false, 'class' => 'form-label'])

<label for="{{ $for }}" class="{{ $class }}">
    {{ isset($label) ? $label : \Str::of(ucfirst($for))->headline() }}
    @if ($required)
        <span class="text-danger">*</span>
    @endif
</label>
