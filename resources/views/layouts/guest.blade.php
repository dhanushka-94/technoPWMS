<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($appBranding) ? $appBranding->company_name : config('app.name', 'PWMS') }}</title>

        <script>
            (() => {
                const getSystemPreference = () => {
                    if (!window.matchMedia) return 'light';
                    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                };

                const getStoredPreference = () => {
                    const stored = localStorage.getItem('theme');
                    if (stored === 'dark' || stored === 'light') return stored;
                    return null;
                };

                const applyTheme = (mode) => {
                    document.documentElement.classList.toggle('dark', mode === 'dark');
                };

                const setTheme = (mode) => {
                    localStorage.setItem('theme', mode);
                    applyTheme(mode);
                };

                const resetTheme = () => {
                    localStorage.removeItem('theme');
                    applyTheme(getSystemPreference());
                };

                const toggleTheme = () => {
                    const isDark = document.documentElement.classList.contains('dark');
                    setTheme(isDark ? 'light' : 'dark');
                };

                const initial = getStoredPreference() ?? getSystemPreference();
                applyTheme(initial);

                try {
                    const media = window.matchMedia('(prefers-color-scheme: dark)');
                    const handleChange = () => {
                        if (getStoredPreference() !== null) return;
                        applyTheme(getSystemPreference());
                    };
                    media.addEventListener?.('change', handleChange);
                    media.addListener?.(handleChange);
                } catch {
                    // no-op
                }

                window.__pwmsTheme = { apply: applyTheme, set: setTheme, toggle: toggleTheme, reset: resetTheme };
            })();
        </script>

        <!-- Favicon -->
        @if(isset($appBranding) && $appBranding->favicon_path)
            <link rel="icon" type="image/png" href="{{ Storage::url($appBranding->favicon_path) }}">
        @else
            <link rel="icon" type="image/png" href="{{ route('brand.favicon') }}">
            <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Custom Branding Colors -->
        @if(isset($appBranding) && ($appBranding->primary_color || $appBranding->secondary_color))
        <style>
            :root {
                --primary-color: {{ $appBranding->primary_color ?? '#4F46E5' }};
                --secondary-color: {{ $appBranding->secondary_color ?? '#10B981' }};
            }
            
            .bg-indigo-600 {
                background-color: var(--primary-color) !important;
            }
            .hover\:bg-indigo-700:hover {
                background-color: color-mix(in srgb, var(--primary-color) 90%, black) !important;
            }
            .text-indigo-600 {
                color: var(--primary-color) !important;
            }
            .hover\:text-indigo-900:hover {
                color: color-mix(in srgb, var(--primary-color) 80%, black) !important;
            }
        </style>
        @endif
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100 dark:bg-slate-950 dark:text-slate-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-slate-950">
            <div class="w-full sm:max-w-md px-6 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950" aria-label="Go to homepage" tabindex="0">
                    @if(isset($appBranding) && $appBranding->logo_path)
                        <img src="{{ Storage::url($appBranding->logo_path) }}" alt="{{ $appBranding->company_name ?? 'Logo' }}" class="h-20 w-auto mb-2">
                    @else
                        <x-application-logo class="h-12 w-auto" />
                    @endif
                    
                    @if(isset($appBranding) && $appBranding->company_name)
                        <span class="text-xl font-bold text-gray-800 dark:text-slate-100">{{ $appBranding->company_name }}</span>
                    @else
                        <span class="text-xl font-bold text-gray-800 dark:text-slate-100">{{ config('app.name', 'PWMS') }}</span>
                    @endif
                </a>

                <x-theme-toggle />
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md ring-1 ring-inset ring-gray-200 overflow-hidden sm:rounded-lg dark:bg-slate-900 dark:ring-slate-800">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
