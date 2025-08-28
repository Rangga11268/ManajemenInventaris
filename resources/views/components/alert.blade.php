@props(['type' => 'success', 'message'])

@php
    $alertClasses = [
        'success' => 'text-green-800 bg-green-50 dark:bg-gray-800 dark:text-green-400',
        'update' => 'text-blue-800 bg-blue-50 dark:bg-gray-800 dark:text-blue-400',
        'delete' => 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400',
        'error' => 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400',
    ];

    $iconClasses = [
        'success' => 'fa-check-circle',
        'update' => 'fa-info-circle',
        'delete' => 'fa-times-circle',
        'error' => 'fa-exclamation-circle',
    ];
@endphp

<div class="p-4 mb-4 text-sm rounded-lg {{ $alertClasses[$type] }}" role="alert">
    <i class="fas {{ $iconClasses[$type] }} mr-2"></i>
    <span class="font-medium">{{ ucfirst($type) }}!</span> {{ $message }}
</div>
