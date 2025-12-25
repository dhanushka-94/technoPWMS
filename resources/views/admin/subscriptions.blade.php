<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
                Subscription Management
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-500/10 dark:border-green-500/20 dark:text-green-200">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <div class="text-sm text-gray-500 dark:text-slate-400">Total Users</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-slate-100">{{ $stats['total_users'] }}</div>
                    </div>
                </div>

                <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg border border-blue-200 dark:bg-blue-500/10 dark:border-blue-500/20">
                    <div class="p-6">
                        <div class="text-sm text-blue-600 dark:text-blue-200">Free Plan</div>
                        <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ $stats['free_users'] }}</div>
                    </div>
                </div>

                <div class="bg-purple-50 overflow-hidden shadow-sm sm:rounded-lg border border-purple-200 dark:bg-purple-500/10 dark:border-purple-500/20">
                    <div class="p-6">
                        <div class="text-sm text-purple-600 dark:text-purple-200">Premium</div>
                        <div class="text-2xl font-bold text-purple-900 dark:text-purple-100">{{ $stats['premium_users'] }}</div>
                    </div>
                </div>

                <div class="bg-pink-50 overflow-hidden shadow-sm sm:rounded-lg border border-pink-200 dark:bg-pink-500/10 dark:border-pink-500/20">
                    <div class="p-6">
                        <div class="text-sm text-pink-600 dark:text-pink-200">Business</div>
                        <div class="text-2xl font-bold text-pink-900 dark:text-pink-100">{{ $stats['business_users'] }}</div>
                    </div>
                </div>

                <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg border border-green-200 dark:bg-green-500/10 dark:border-green-500/20">
                    <div class="p-6">
                        <div class="text-sm text-green-600 dark:text-green-200">Trial Active</div>
                        <div class="text-2xl font-bold text-green-900 dark:text-green-100">{{ $stats['trial_active'] }}</div>
                    </div>
                </div>

                <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg border border-red-200 dark:bg-red-500/10 dark:border-red-500/20">
                    <div class="p-6">
                        <div class="text-sm text-red-600 dark:text-red-200">Trial Expired</div>
                        <div class="text-2xl font-bold text-red-900 dark:text-red-100">{{ $stats['trial_expired'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.subscriptions') }}" class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">🔍 Filters</h3>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Search -->
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Search</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}"
                                       class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                       placeholder="Name or email...">
                            </div>

                            <!-- Plan Filter -->
                            <div>
                                <label for="plan" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Subscription Plan</label>
                                <select name="plan" id="plan" class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                    <option value="">All Plans</option>
                                    <option value="free" {{ request('plan') == 'free' ? 'selected' : '' }}>Free</option>
                                    <option value="premium" {{ request('plan') == 'premium' ? 'selected' : '' }}>Premium</option>
                                    <option value="business" {{ request('plan') == 'business' ? 'selected' : '' }}>Business</option>
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Status</label>
                                <select name="status" id="status" class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="trial_active" {{ request('status') == 'trial_active' ? 'selected' : '' }}>Trial Active</option>
                                    <option value="trial_expired" {{ request('status') == 'trial_expired' ? 'selected' : '' }}>Trial Expired</option>
                                </select>
                            </div>

                            <!-- Filter Buttons -->
                            <div class="flex items-end gap-2">
                                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                    Filter
                                </button>
                                <a href="{{ route('admin.subscriptions') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 dark:border dark:border-slate-700">
                                    Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Users ({{ $users->total() }})</h3>

                    @if($users->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800">
                                <thead class="bg-gray-50 dark:bg-slate-950">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">User</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Current Plan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Trial Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-slate-900 divide-y divide-gray-200 dark:divide-slate-800">
                                    @foreach($users as $user)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="font-medium text-gray-900 dark:text-slate-100">{{ $user->name }}</div>
                                                <div class="text-sm text-gray-500 dark:text-slate-400">{{ $user->email }}</div>
                                                <div class="text-xs text-gray-400 dark:text-slate-500">Joined: {{ $user->created_at->format('M d, Y') }}</div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs rounded-full font-semibold
                                                    {{ $user->subscription_plan === 'free' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $user->subscription_plan === 'premium' ? 'bg-purple-100 text-purple-800' : '' }}
                                                    {{ $user->subscription_plan === 'business' ? 'bg-pink-100 text-pink-800' : '' }}
                                                ">
                                                    {{ ucfirst($user->subscription_plan) }}
                                                </span>
                                                @if($user->subscription_started_at)
                                                    <div class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                                                        Since: {{ $user->subscription_started_at->format('M d, Y') }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                @if($user->trial_ends_at)
                                                    @if($user->isTrialExpired())
                                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                                            Expired
                                                        </span>
                                                        <div class="text-xs text-red-600 mt-1">
                                                            {{ $user->trial_ends_at->format('M d, Y') }}
                                                        </div>
                                                    @else
                                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                                            {{ now()->diffInDays($user->trial_ends_at) }} days left
                                                        </span>
                                                        <div class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                                                            Ends: {{ $user->trial_ends_at->format('M d, Y') }}
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="text-gray-400 dark:text-slate-500">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs rounded-full font-semibold
                                                    {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}
                                                ">
                                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                <button onclick="openModal{{ $user->id }}()" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 mr-3">
                                                    Edit Subscription
                                                </button>
                                                
                                                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="inline"
                                                      onsubmit="return confirm('Toggle user status?');">
                                                    @csrf
                                                    <button type="submit" class="text-{{ $user->is_active ? 'red' : 'green' }}-600 hover:text-{{ $user->is_active ? 'red' : 'green' }}-900">
                                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <tr id="modal{{ $user->id }}" class="hidden">
                                            <td colspan="5" class="px-4 py-6 bg-gray-50 dark:bg-slate-950">
                                                <div class="max-w-2xl mx-auto">
                                                    <h4 class="text-lg font-semibold mb-4">Edit Subscription: {{ $user->name }}</h4>
                                                    
                                                    <form action="{{ route('admin.users.subscription-admin', $user) }}" method="POST" class="space-y-4">
                                                        @csrf

                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <!-- Subscription Plan -->
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">Subscription Plan</label>
                                                                <select name="subscription_plan" required class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                                                    <option value="free" {{ $user->subscription_plan === 'free' ? 'selected' : '' }}>Free</option>
                                                                    <option value="premium" {{ $user->subscription_plan === 'premium' ? 'selected' : '' }}>Premium ($9.99/mo)</option>
                                                                    <option value="business" {{ $user->subscription_plan === 'business' ? 'selected' : '' }}>Business ($29.99/mo)</option>
                                                                </select>
                                                            </div>

                                                            <!-- Trial Days -->
                                                            <div>
                                                                <label class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">Trial Days (Optional)</label>
                                                                <input type="number" name="trial_days" min="0" max="365"
                                                                       class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                                                       placeholder="e.g., 30">
                                                                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Set custom trial period</p>
                                                            </div>
                                                        </div>

                                                        <!-- Clear Trial -->
                                                        <div class="flex items-center">
                                                            <input type="checkbox" name="clear_trial" value="1" id="clear_trial{{ $user->id }}"
                                                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                            <label for="clear_trial{{ $user->id }}" class="ml-2 text-sm text-gray-600 dark:text-slate-300">
                                                                Clear existing trial period
                                                            </label>
                                                        </div>

                                                        <!-- Current Info -->
                                                        <div class="bg-blue-50 border border-blue-200 rounded p-3">
                                                            <p class="text-sm text-blue-900">
                                                                <strong>Current:</strong> {{ ucfirst($user->subscription_plan) }}
                                                                @if($user->trial_ends_at)
                                                                    | Trial: {{ $user->isTrialExpired() ? 'Expired' : now()->diffInDays($user->trial_ends_at) . ' days left' }}
                                                                @endif
                                                            </p>
                                                        </div>

                                                        <!-- Buttons -->
                                                        <div class="flex justify-end gap-3">
                                                            <button type="button" onclick="closeModal{{ $user->id }}()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800 dark:border dark:border-slate-700">
                                                                Cancel
                                                            </button>
                                                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                                                Update Subscription
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        <script>
                                            function openModal{{ $user->id }}() {
                                                document.getElementById('modal{{ $user->id }}').classList.remove('hidden');
                                            }
                                            function closeModal{{ $user->id }}() {
                                                document.getElementById('modal{{ $user->id }}').classList.add('hidden');
                                            }
                                        </script>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $users->links() }}
                        </div>
                    @else
                        <p class="text-center py-8 text-gray-500">No users found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

