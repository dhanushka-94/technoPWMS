<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            Activity Logs
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Info Banner -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 dark:bg-blue-500/10 dark:border-blue-500/20">
                <h3 class="font-semibold text-blue-900 mb-2 dark:text-blue-200">📊 System Activity Logs</h3>
                <p class="text-blue-800 text-sm dark:text-blue-100/90">
                    Track all activities within your account. Use filters to find specific events.
                    @if(auth()->user()->isSuperAdmin())
                        As Super Admin, you can view all user activities.
                    @endif
                </p>
            </div>

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <form method="GET" action="{{ route('activity-logs.index') }}" class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">🔍 Filters</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- User Filter (Super Admin only) -->
                            @if(auth()->user()->isSuperAdmin() && $users->count() > 0)
                                <div>
                                    <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">User</label>
                                    <select name="user_id" id="user_id" class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                        <option value="">All Users</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <!-- Action Filter -->
                            <div>
                                <label for="action" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Action</label>
                                <select name="action" id="action" class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                    <option value="">All Actions</option>
                                    @foreach($actions as $action)
                                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                            {{ ucwords(str_replace('_', ' ', $action)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Entity Type Filter -->
                            <div>
                                <label for="entity_type" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Entity Type</label>
                                <select name="entity_type" id="entity_type" class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                    <option value="">All Types</option>
                                    @foreach($entityTypes as $entityType)
                                        <option value="{{ $entityType }}" {{ request('entity_type') == $entityType ? 'selected' : '' }}>
                                            {{ $entityType }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Date From -->
                            <div>
                                <label for="date_from" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Date From</label>
                                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                                       class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                            </div>

                            <!-- Date To -->
                            <div>
                                <label for="date_to" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">Date To</label>
                                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                                       class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                            </div>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="flex gap-3 pt-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Apply Filters
                            </button>
                            <a href="{{ route('activity-logs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 dark:border dark:border-slate-700">
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Activity Logs Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Recent Activities ({{ $logs->total() }} total)</h3>

                    @if($logs->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800">
                                <thead class="bg-gray-50 dark:bg-slate-950">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Time</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">User</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Action</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Entity</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Description</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">IP Address</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-slate-900 divide-y divide-gray-200 dark:divide-slate-800">
                                    @foreach($logs as $log)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                                <div>{{ $log->created_at->format('M d, Y') }}</div>
                                                <div class="text-xs text-gray-400 dark:text-slate-500">{{ $log->created_at->format('H:i:s') }}</div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                @if($log->user)
                                                    <div class="font-medium text-gray-900 dark:text-slate-100">{{ $log->user->name }}</div>
                                                    <div class="text-xs text-gray-500 dark:text-slate-400">{{ $log->user->email }}</div>
                                                @else
                                                    <span class="text-gray-400 dark:text-slate-500">System</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs rounded-full 
                                                    {{ str_contains($log->action, 'created') ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ str_contains($log->action, 'updated') ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ str_contains($log->action, 'deleted') ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ str_contains($log->action, 'exported') ? 'bg-purple-100 text-purple-800' : '' }}
                                                    {{ str_contains($log->action, 'imported') ? 'bg-indigo-100 text-indigo-800' : '' }}
                                                    {{ !str_contains($log->action, 'created') && !str_contains($log->action, 'updated') && !str_contains($log->action, 'deleted') && !str_contains($log->action, 'exported') && !str_contains($log->action, 'imported') ? 'bg-gray-100 text-gray-800' : '' }}
                                                ">
                                                    {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                                @if($log->entity_type)
                                                    <div>{{ $log->entity_type }}</div>
                                                    @if($log->entity_id)
                                                        <div class="text-xs text-gray-400 dark:text-slate-500">ID: {{ $log->entity_id }}</div>
                                                    @endif
                                                @else
                                                    <span class="text-gray-400 dark:text-slate-500">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-slate-200">
                                                <div class="max-w-md">{{ $log->description ?? '-' }}</div>
                                                @if($log->metadata)
                                                    <details class="mt-1">
                                                        <summary class="text-xs text-indigo-600 cursor-pointer dark:text-indigo-400">View metadata</summary>
                                                        <pre class="mt-1 text-xs bg-gray-50 p-2 rounded overflow-auto dark:bg-slate-950 dark:border dark:border-slate-800">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                                                    </details>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                                {{ $log->ip_address ?? '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $logs->links() }}
                        </div>
                    @else
                        <p class="text-center py-8 text-gray-500 dark:text-slate-400">No activity logs found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

