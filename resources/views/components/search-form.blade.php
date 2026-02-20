@props([
    'action' => '',
    'placeholder' => 'Cari data...',
    'value' => '',
])

<form action="{{ $action }}" method="GET" class="relative group">
    <div class="relative">
        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
            <svg class="w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors duration-200"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
        </div>
        <input type="search" name="search" value="{{ $value }}"
            class="form-control pl-10 pr-10 py-2.5 w-full sm:w-[300px] bg-white transition-all duration-200 focus:w-full sm:focus:w-[350px]"
            placeholder="{{ $placeholder }}" autocomplete="off" />
        @if ($value)
            <a href="{{ $action }}"
                class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer text-slate-400 hover:text-slate-600 transition-colors"
                title="Reset Pencarian">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        @endif
    </div>
</form>
