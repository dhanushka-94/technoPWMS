@props([
    'label' => 'Toggle dark mode',
])

<button
    type="button"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center rounded-lg p-2 text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:text-slate-100 dark:ring-slate-800 dark:hover:bg-slate-900/50 dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950',
    ]) }}
    aria-label="{{ $label }}"
    tabindex="0"
    onclick="window.__pwmsTheme?.toggle?.()"
>
    <span class="sr-only">{{ $label }}</span>

    {{-- Sun (shown in dark mode; click to switch to light) --}}
    <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M12 3v2.25M12 18.75V21M4.22 4.22l1.59 1.59M18.19 18.19l1.59 1.59M3 12h2.25M18.75 12H21M4.22 19.78l1.59-1.59M18.19 5.81l1.59-1.59" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M12 17.25a5.25 5.25 0 1 0 0-10.5 5.25 5.25 0 0 0 0 10.5Z" stroke="currentColor" stroke-width="1.8"/>
    </svg>

    {{-- Moon (shown in light mode; click to switch to dark) --}}
    <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M21 14.1A8.1 8.1 0 0 1 9.9 3 6.9 6.9 0 1 0 21 14.1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
    </svg>
</button>



