@props(['name', 'label', 'disabled' => false, 'required' => false])

<x-input-label for="{{ $name }}" label="{{ isset($label) ? $label : \Str::of(ucfirst($name))->headline() }}" :required="$required" />
<input type="password" name="{{ $name }}" {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'form-control']) !!} id="{{ $name }}" aria-describedby="{{ $name }}Help">
