<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-slate-100">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <!-- Trial Warning -->
            @if($trial_info && $trial_info['days_remaining'] >= 0 && $trial_info['days_remaining'] < 7)
                <div class="mb-4 rounded-lg bg-yellow-50 p-4 border border-yellow-200 dark:bg-yellow-500/10 dark:border-yellow-500/20">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700 dark:text-yellow-200">
                                <strong>Trial Ending Soon!</strong> Your trial expires in {{ $trial_info['days_remaining'] }} {{ $trial_info['days_remaining'] == 1 ? 'day' : 'days' }}.
                                <a href="#" class="font-medium underline hover:text-yellow-600 dark:hover:text-yellow-100">Upgrade now</a> to continue using all features.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                <!-- Passwords Card -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">
                                        Passwords
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-slate-100">
                                            {{ $stats['password_count'] }} / {{ $stats['password_limit'] === PHP_INT_MAX ? '∞' : $stats['password_limit'] }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('passwords.create') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                                Add New Password
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Personal Info Card -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">
                                        Personal Information
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-slate-100">
                                            {{ $stats['personal_info_count'] }} / {{ $stats['personal_info_limit'] === PHP_INT_MAX ? '∞' : $stats['personal_info_limit'] }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('personal-info.create') }}" class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-500">
                                Add New Entry
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Support Tickets Card -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">
                                        Active Tickets
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-slate-100">
                                            {{ $stats['active_tickets'] }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('support.create') }}" class="inline-flex items-center text-sm font-medium text-purple-600 hover:text-purple-500">
                                Create New Ticket
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Passwords -->
            @if($recent_passwords->count() > 0)
                <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-slate-100">Recent Passwords</h3>
                        <div class="space-y-3">
                            @foreach($recent_passwords as $password)
                                <div class="flex items-center justify-between border-b border-gray-200 dark:border-slate-800 pb-3 last:border-0">
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            @if($password->is_favorite)
                                                <svg class="h-4 w-4 text-yellow-400 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endif
                                            <p class="font-medium text-gray-900 dark:text-slate-100">{{ $password->title }}</p>
                                        </div>
                                        @if($password->website)
                                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">{{ $password->website }}</p>
                                        @endif
                                        @if($password->category)
                                            <span class="mt-1 inline-block rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-slate-800 dark:text-slate-200">
                                                {{ $password->category }}
                                            </span>
                                        @endif
                                    </div>
                                    <a href="{{ route('passwords.show', $password) }}" class="ml-4 inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                        View
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 text-center">
                            <a href="{{ route('passwords.index') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                                View All Passwords
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-slate-100">No passwords yet</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Get started by creating your first password.</p>
                        <div class="mt-6">
                            <a href="{{ route('passwords.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                New Password
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Recent Personal Information -->
            @if($recent_personal_info->count() > 0)
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-slate-100">Recent Personal Information</h3>
                        <div class="space-y-3">
                            @foreach($recent_personal_info as $info)
                                <div class="flex items-center justify-between border-b border-gray-200 dark:border-slate-800 pb-3 last:border-0">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 dark:text-slate-100">{{ $info->title }}</p>
                                        <span class="mt-1 inline-block rounded-full bg-{{ $info->type === 'identity' ? 'blue' : ($info->type === 'payment' ? 'green' : ($info->type === 'address' ? 'purple' : 'gray')) }}-100 px-2 py-1 text-xs font-medium text-{{ $info->type === 'identity' ? 'blue' : ($info->type === 'payment' ? 'green' : ($info->type === 'address' ? 'purple' : 'gray')) }}-600 capitalize">
                                            {{ $info->type }}
                                        </span>
                                    </div>
                                    <a href="{{ route('personal-info.show', $info) }}" class="ml-4 inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">
                                        View
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 text-center">
                            <a href="{{ route('personal-info.index') }}" class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-500">
                                View All Personal Information
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

