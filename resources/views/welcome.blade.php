<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'PWMS') }}</title>
        <meta name="description" content="A secure, modern password and personal information management system." />

        <link rel="icon" type="image/png" href="{{ route('brand.favicon') }}">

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

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-50">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-40 left-1/2 h-[520px] w-[520px] -translate-x-1/2 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-400/10"></div>
                <div class="absolute -bottom-48 left-1/4 h-[520px] w-[520px] rounded-full bg-sky-500/10 blur-3xl dark:bg-sky-400/10"></div>
            </div>

            <header class="relative z-10">
                <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950" aria-label="Go to homepage" tabindex="0">
                        <x-application-logo class="h-10 w-auto" />
                        <span class="text-lg font-semibold tracking-tight">{{ config('app.name', 'PWMS') }}</span>
                    </a>

            @if (Route::has('login'))
                        <nav class="flex items-center gap-2 sm:gap-3">
                            <x-theme-toggle />
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:bg-indigo-500 dark:ring-indigo-500 dark:hover:bg-indigo-400 dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950"
                                    aria-label="Go to dashboard"
                                    tabindex="0"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                                    class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:text-slate-100 dark:ring-slate-800 dark:hover:bg-slate-900/50 dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950"
                                    aria-label="Log in"
                                    tabindex="0"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                        class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:bg-white dark:text-slate-950 dark:ring-white dark:hover:bg-slate-200 dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950"
                                        aria-label="Create an account"
                                        tabindex="0"
                                    >
                                        Get started
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
                </div>
        </header>

            <main class="relative z-10">
                <section class="mx-auto w-full max-w-7xl px-4 pb-16 pt-10 sm:px-6 sm:pb-20 lg:px-8 lg:pb-24 lg:pt-14">
                    <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-12">
                        <div>
                            <p class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200 dark:bg-slate-900/60 dark:text-slate-200 dark:ring-slate-800">
                                Secure • Fast • Team-ready
                            </p>

                            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                                Store passwords the right way.
                                <span class="block text-indigo-600 dark:text-indigo-400">Share safely. Work confidently.</span>
                            </h1>

                            <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-slate-300">
                                PWMS helps you manage passwords, personal information, and team access with a clean experience and built-in security-focused workflows.
                            </p>

                            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:bg-indigo-500 dark:hover:bg-indigo-400 dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950"
                                        aria-label="Create your account"
                                        tabindex="0"
                                    >
                                        Create free account
                                    </a>
                                @endif

                                <a
                                    href="{{ Route::has('login') ? route('login') : url('/dashboard') }}"
                                    class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-slate-900 ring-1 ring-inset ring-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:text-white dark:ring-slate-700 dark:hover:bg-slate-900/60 dark:focus:ring-indigo-400 dark:focus:ring-offset-slate-950"
                                    aria-label="Sign in"
                                    tabindex="0"
                                >
                                    Sign in
                                </a>
                            </div>

                            <div class="mt-8 grid max-w-xl grid-cols-1 gap-3 sm:grid-cols-3">
                                <div class="rounded-xl bg-white/60 p-4 ring-1 ring-inset ring-slate-200 backdrop-blur dark:bg-slate-900/40 dark:ring-slate-800">
                                    <p class="text-sm font-semibold">Encryption-first</p>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Designed for secure storage workflows.</p>
                                </div>
                                <div class="rounded-xl bg-white/60 p-4 ring-1 ring-inset ring-slate-200 backdrop-blur dark:bg-slate-900/40 dark:ring-slate-800">
                                    <p class="text-sm font-semibold">Password sharing</p>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Share with Premium/Business controls.</p>
                                </div>
                                <div class="rounded-xl bg-white/60 p-4 ring-1 ring-inset ring-slate-200 backdrop-blur dark:bg-slate-900/40 dark:ring-slate-800">
                                    <p class="text-sm font-semibold">Teams</p>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Invite members and manage access.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="rounded-2xl bg-gradient-to-b from-slate-50 to-white p-6 shadow-xl ring-1 ring-inset ring-slate-200 dark:from-slate-900/50 dark:to-slate-950 dark:ring-slate-800">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="rounded-xl bg-indigo-600/10 p-2 ring-1 ring-inset ring-indigo-600/20 dark:bg-indigo-400/10 dark:ring-indigo-400/20">
                                            <x-application-logo class="h-10 w-auto" />
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold">Your vault</p>
                                            <p class="text-xs text-slate-600 dark:text-slate-300">Clean, searchable, and organized.</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-500/20 dark:text-emerald-300">
                                        Live-ready
                            </span>
                                </div>

                                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-inset ring-slate-200 dark:bg-slate-950/40 dark:ring-slate-800">
                                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Passwords</p>
                                        <p class="mt-2 text-sm font-semibold">Search, favorite, and categorize</p>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Find credentials instantly with filters.</p>
                                    </div>
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-inset ring-slate-200 dark:bg-slate-950/40 dark:ring-slate-800">
                                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Personal info</p>
                                        <p class="mt-2 text-sm font-semibold">Secure sensitive records</p>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Store IDs, notes, and more safely.</p>
                                    </div>
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-inset ring-slate-200 dark:bg-slate-950/40 dark:ring-slate-800">
                                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Sharing</p>
                                        <p class="mt-2 text-sm font-semibold">Controlled access</p>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Share with permissions and auditing.</p>
                                    </div>
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-inset ring-slate-200 dark:bg-slate-950/40 dark:ring-slate-800">
                                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Support</p>
                                        <p class="mt-2 text-sm font-semibold">Built-in helpdesk</p>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Tickets & replies for users/admins.</p>
                                    </div>
                                </div>

                                <div class="mt-6 rounded-xl bg-indigo-600 p-4 text-white shadow-sm dark:bg-indigo-500">
                                    <p class="text-sm font-semibold">Ready to start?</p>
                                    <p class="mt-1 text-xs text-white/90">Create an account and begin your secure vault in minutes.</p>
                                    <div class="mt-4 flex items-center gap-3">
                                        @if (Route::has('register'))
                                            <a
                                                href="{{ route('register') }}"
                                                class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 dark:focus:ring-offset-indigo-500"
                                                aria-label="Create your account now"
                                                tabindex="0"
                                            >
                                                Get started
                                            </a>
                                        @endif
                                        <a
                                            href="{{ Route::has('login') ? route('login') : url('/dashboard') }}"
                                            class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-white ring-1 ring-inset ring-white/30 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 dark:focus:ring-offset-indigo-500"
                                            aria-label="Sign in to your account"
                                            tabindex="0"
                                        >
                                            Sign in
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                </section>

                <section class="border-t border-slate-200/70 bg-slate-50/50 py-14 dark:border-slate-800 dark:bg-slate-950/40">
                    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="grid gap-6 lg:grid-cols-3">
                            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-inset ring-slate-200 dark:bg-slate-950/60 dark:ring-slate-800">
                                <p class="text-sm font-semibold">Role-based access</p>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">User/admin/super-admin flows for real-world control.</p>
                            </div>
                            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-inset ring-slate-200 dark:bg-slate-950/60 dark:ring-slate-800">
                                <p class="text-sm font-semibold">Plans & subscriptions</p>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Free, Premium, and Business-ready feature gating.</p>
                            </div>
                            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-inset ring-slate-200 dark:bg-slate-950/60 dark:ring-slate-800">
                                <p class="text-sm font-semibold">Audit-friendly</p>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Activity logs help keep teams accountable.</p>
                            </div>
                        </div>
                </div>
                </section>
            </main>

            <footer class="relative z-10 border-t border-slate-200 py-10 dark:border-slate-800">
                <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:flex-row sm:items-center sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="h-8 w-auto" />
                        <p class="text-sm text-slate-600 dark:text-slate-300">
                            © {{ date('Y') }} {{ config('app.name', 'PWMS') }}. All rights reserved.
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white" aria-label="Log in" tabindex="0">Log in</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300" aria-label="Register" tabindex="0">Register</a>
                        @endif
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>


