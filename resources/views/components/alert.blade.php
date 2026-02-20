@props(['type' => 'success', 'message'])

@php
    $alertClasses = [
        'success' => 'alert alert-success',
        'update' => 'alert alert-info',
        'delete' => 'alert alert-error',
        'error' => 'alert alert-error',
    ];
@endphp

<div class="{{ $alertClasses[$type] }}" role="alert" x-data="{ show: true }" x-show="show" x-transition>
    @if ($type === 'success')
        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    @elseif ($type === 'update')
        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    @else
        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    @endif
    <span>{{ $message }}</span>
    <button @click="show = false" class="ml-auto flex-shrink-0 opacity-60 hover:opacity-100 transition">&times;</button>
</div>
