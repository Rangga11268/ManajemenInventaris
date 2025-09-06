@props(['type' => 'success', 'message'])

@php
    $alertClasses = [
        'success' => 'alert alert-success',
        'update' => 'alert alert-info',
        'delete' => 'alert alert-error',
        'error' => 'alert alert-error',
    ];

    $iconClasses = [
        'success' => 'fa-check-circle',
        'update' => 'fa-info-circle',
        'delete' => 'fa-times-circle',
        'error' => 'fa-exclamation-circle',
    ];
@endphp

<div class="{{ $alertClasses[$type] }}" role="alert">
    <i class="fas {{ $iconClasses[$type] }} mr-2"></i>
    <span class="font-medium">{{ ucfirst($type) }}!</span> {{ $message }}
</div>
