<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
                {{ $team->name }}
            </h2>
            <div class="flex gap-2">
                @if($isOwner)
                    <a href="{{ route('teams.edit', $team) }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 dark:bg-slate-200 dark:text-slate-900 dark:hover:bg-white">
                        Edit Team
                    </a>
                @endif
                <a href="{{ route('teams.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 dark:border dark:border-slate-700">
                    Back to Teams
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-500/10 dark:border-green-500/20 dark:text-green-200">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-500/10 dark:border-red-500/20 dark:text-red-200">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Team Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Team Information</h3>
                    
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Team Name</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">{{ $team->name }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Owner</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">
                                {{ $team->owner->name }}<br>
                                <span class="text-gray-500 dark:text-slate-400">{{ $team->owner->email }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Created</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">{{ $team->created_at->format('M d, Y') }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Status</dt>
                            <dd class="mt-1">
                                <span class="px-2 py-1 text-xs rounded-full {{ $team->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $team->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>

                        @if($team->description)
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Description</dt>
                                <dd class="mt-1 text-sm text-gray-700 dark:text-slate-300">{{ $team->description }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Add Member (Owner Only) -->
            @if($isOwner && $availableUsers->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">➕ Add Team Member</h3>
                        
                        <form method="POST" action="{{ route('teams.add-member', $team) }}" class="flex gap-3">
                            @csrf
                            
                            <select name="user_id" required class="flex-1 rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                <option value="">Select a user...</option>
                                @foreach($availableUsers as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>

                            <select name="role" required class="rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                <option value="member">Member</option>
                                <option value="admin">Admin</option>
                            </select>

                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Add Member
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Team Members -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">👥 Team Members ({{ $team->members->count() + 1 }})</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800">
                            <thead class="bg-gray-50 dark:bg-slate-950">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Joined</th>
                                    @if($isOwner)
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-slate-900 divide-y divide-gray-200 dark:divide-slate-800">
                                <!-- Team Owner -->
                                <tr class="bg-yellow-50 dark:bg-yellow-500/10">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900 dark:text-slate-100">{{ $team->owner->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                        {{ $team->owner->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-semibold">
                                            Owner
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                        {{ $team->created_at->format('M d, Y') }}
                                    </td>
                                    @if($isOwner)
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                            -
                                        </td>
                                    @endif
                                </tr>

                                <!-- Team Members -->
                                @foreach($team->members as $member)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-medium text-gray-900 dark:text-slate-100">{{ $member->user->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-slate-400">
                                            {{ $member->user->email }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($isOwner)
                                                <form method="POST" action="{{ route('teams.update-member-role', [$team, $member]) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="role" onchange="this.form.submit()"
                                                        class="px-2 py-1 text-xs rounded-full border-0 {{ $member->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                                        <option value="member" {{ $member->role === 'member' ? 'selected' : '' }}>Member</option>
                                                        <option value="admin" {{ $member->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                    </select>
                                                </form>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full {{ $member->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                                    {{ ucfirst($member->role) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $member->joined_at->format('M d, Y') }}
                                        </td>
                                        @if($isOwner || $member->user_id === auth()->id())
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <form action="{{ route('teams.remove-member', [$team, $member]) }}" method="POST" class="inline"
                                                    onsubmit="return confirm('Remove this member from the team?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                        {{ $member->user_id === auth()->id() ? 'Leave' : 'Remove' }}
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

