<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $appBranding->company_name ?? config('app.name', 'PWMS') }}</title>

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
        @if($appBranding->favicon_path)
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
        @if($appBranding->primary_color || $appBranding->secondary_color)
        <style>
            :root {
                --primary-color: {{ $appBranding->primary_color ?? '#4F46E5' }};
                --secondary-color: {{ $appBranding->secondary_color ?? '#10B981' }};
            }
            
            /* Apply primary color to buttons and links */
            .bg-indigo-600 {
                background-color: var(--primary-color) !important;
            }
            .hover\:bg-indigo-700:hover {
                background-color: color-mix(in srgb, var(--primary-color) 90%, black) !important;
            }
            .border-indigo-700 {
                border-color: color-mix(in srgb, var(--primary-color) 90%, black) !important;
            }
            .text-indigo-600 {
                color: var(--primary-color) !important;
            }
            .focus\:border-indigo-500:focus {
                border-color: var(--primary-color) !important;
            }
            .focus\:ring-indigo-500:focus {
                --tw-ring-color: var(--primary-color) !important;
            }
            
            /* Apply secondary color */
            .bg-green-600 {
                background-color: var(--secondary-color) !important;
            }
            .text-green-600 {
                color: var(--secondary-color) !important;
            }
        </style>
        @endif
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="min-h-screen bg-gray-100 dark:bg-slate-950">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
