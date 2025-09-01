@props(['disabled' => false, 'options' => [], 'selected' => null])

@php
    $name = $attributes->get('name');
    $selected = old($name, $selected);
@endphp

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' =>
        'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm',
]) !!}>
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" @if ($selected == $value) selected @endif>
            {{ $label }}
        </option>
    @endforeach
</select>
