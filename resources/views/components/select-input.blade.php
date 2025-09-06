@props(['disabled' => false, 'options' => [], 'selected' => null])

@php
    $name = $attributes->get('name');
    $selected = old($name, $selected);
@endphp

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' =>
        'form-control form-select',
]) !!}>
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" @if ($selected == $value) selected @endif>
            {{ $label }}
        </option>
    @endforeach
</select>
