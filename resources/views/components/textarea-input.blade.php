@props(['disabled' => false])

<textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' =>
        'form-control',
    'style' => 'resize:none;',
]) !!}>
{{ $slot }}</textarea>
