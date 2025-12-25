<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-slate-100">
            {{ __('Super Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <!-- System Stats -->
            <div class="mb-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-blue-500 p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">Total Users</dt>
                                <dd class="mt-1 text-3xl font-semibold text-gray-900 dark:text-slate-100">{{ $stats['total_users'] }}</dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-green-500 p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">Total Passwords</dt>
                                <dd class="mt-1 text-3xl font-semibold text-gray-900 dark:text-slate-100">{{ $stats['total_passwords'] }}</dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-purple-500 p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">Personal Info</dt>
                                <dd class="mt-1 text-3xl font-semibold text-gray-900 dark:text-slate-100">{{ $stats['total_personal_info'] }}</dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-yellow-500 p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 dark:text-slate-400 truncate">Open Tickets</dt>
                                <dd class="mt-1 text-3xl font-semibold text-gray-900 dark:text-slate-100">{{ $stats['open_tickets'] }}</dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subscription Stats -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Subscription Distribution</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-lg border border-gray-200 dark:border-slate-800 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-slate-400">Free Plan</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-slate-100">{{ $stats['free_users'] }}</p>
                                </div>
                                <span class="rounded-full bg-gray-100 dark:bg-slate-800 p-3">
                                    <svg class="h-6 w-6 text-gray-600 dark:text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-blue-600">Premium Plan</p>
                                    <p class="text-2xl font-bold text-blue-900">{{ $stats['premium_users'] }}</p>
                                </div>
                                <span class="rounded-full bg-blue-100 p-3">
                                    <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="rounded-lg border border-purple-200 bg-purple-50 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-purple-600">Business Plan</p>
                                    <p class="text-2xl font-bold text-purple-900">{{ $stats['business_users'] }}</p>
                                </div>
                                <span class="rounded-full bg-purple-100 p-3">
                                    <svg class="h-6 w-6 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Recent Tickets -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100">Recent Support Tickets</h3>
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">View All</a>
                        </div>
                        <div class="space-y-3">
                            @forelse($recent_tickets as $ticket)
                                <div class="flex items-center justify-between border-b border-gray-200 dark:border-slate-800 pb-3 last:border-0">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 dark:text-slate-100">{{ $ticket->ticket_number }}</p>
                                        <p class="text-sm text-gray-500 dark:text-slate-400">{{ Str::limit($ticket->subject, 50) }}</p>
                                        <div class="mt-1 flex items-center space-x-2">
                                            <span class="rounded-full px-2 py-1 text-xs font-medium 
                                                {{ $ticket->status === 'open' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($ticket->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                                                   ($ticket->status === 'resolved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) }}">
                                                {{ ucfirst($ticket->status) }}
                                            </span>
                                            <span class="text-xs text-gray-500 dark:text-slate-400">by {{ $ticket->user->name }}</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-slate-400 text-center py-4">No recent tickets</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Recent Activity</h3>
                        <div class="space-y-3">
                            @forelse($recent_activities as $activity)
                                <div class="flex items-start border-b border-gray-200 dark:border-slate-800 pb-3 last:border-0">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900 dark:text-slate-100">{{ $activity->user->name }}</p>
                                        <p class="text-sm text-gray-600 dark:text-slate-300">{{ $activity->description ?? $activity->action }}</p>
                                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-slate-400 text-center py-4">No recent activity</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <a href="{{ route('admin.users') }}" class="flex items-center justify-center rounded-lg border-2 border-dashed border-gray-300 dark:border-slate-700 p-4 text-center hover:border-gray-400 dark:hover:border-slate-500">
                            <div>
                                <svg class="mx-auto h-8 w-8 text-gray-400 dark:text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="mt-2 block text-sm font-medium text-gray-900 dark:text-slate-100">Manage Users</span>
                            </div>
                        </a>

                        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center rounded-lg border-2 border-dashed border-gray-300 dark:border-slate-700 p-4 text-center hover:border-gray-400 dark:hover:border-slate-500">
                            <div>
                                <svg class="mx-auto h-8 w-8 text-gray-400 dark:text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="mt-2 block text-sm font-medium text-gray-900 dark:text-slate-100">Manage Tickets</span>
                            </div>
                        </a>

                        <a href="{{ route('passwords.index') }}" class="flex items-center justify-center rounded-lg border-2 border-dashed border-gray-300 dark:border-slate-700 p-4 text-center hover:border-gray-400 dark:hover:border-slate-500">
                            <div>
                                <svg class="mx-auto h-8 w-8 text-gray-400 dark:text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span class="mt-2 block text-sm font-medium text-gray-900 dark:text-slate-100">View Analytics</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

