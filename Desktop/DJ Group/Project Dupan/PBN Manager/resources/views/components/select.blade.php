@props(['name', 'id', 'options', 'optionValue', 'optionLabel', 'value'])

<select name="{{ $name }}" id="{{ $id }}" {!! $attributes->merge(['class' => 'form-control']) !!}>
    @if (isset($options))
        @if (isset($optionValue) || isset($optionLabel))
            @foreach ($options as $option)
                <option value="{{ $option[$optionValue] }}" {{ isset($value) && $option[$optionValue] == $value ? 'selected' : '' }}>{{ $option[$optionLabel] }}</option>
            @endforeach
        @else
            @foreach ($options as $key => $option)
                <option value="{{ $key }}" {{ isset($value) && $key == $value ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        @endif
    @endif
</select>
