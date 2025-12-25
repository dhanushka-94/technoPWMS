<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
                Teams
            </h2>
            @if(auth()->user()->isBusinessPlan() || auth()->user()->isSuperAdmin())
                <a href="{{ route('teams.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Create New Team
                </a>
            @endif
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

            <!-- My Teams (Owner) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">👥 Teams I Own</h3>

                    @if($ownedTeams->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($ownedTeams as $team)
                                <div class="border rounded-lg p-4 hover:shadow-lg transition-shadow dark:border-slate-800 dark:bg-slate-950 {{ $team->is_active ? '' : 'bg-gray-50 dark:bg-slate-900/60' }}">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900 dark:text-slate-100 text-lg">{{ $team->name }}</h4>
                                            @if(!$team->is_active)
                                                <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700 mt-1 dark:bg-slate-800 dark:text-slate-200">
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($team->description)
                                        <p class="text-sm text-gray-500 dark:text-slate-400 mb-3 line-clamp-2">{{ $team->description }}</p>
                                    @endif

                                    <div class="text-sm text-gray-500 dark:text-slate-400 mb-3">
                                        <span class="font-medium">{{ $team->members_count }}</span> member{{ $team->members_count !== 1 ? 's' : '' }}
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('teams.show', $team) }}" class="flex-1 text-center px-3 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                            View
                                        </a>
                                        <a href="{{ route('teams.edit', $team) }}" class="flex-1 text-center px-3 py-2 bg-gray-600 text-white text-sm rounded hover:bg-gray-700">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-slate-400">You haven't created any teams yet.</p>
                            @if(auth()->user()->isBusinessPlan() || auth()->user()->isSuperAdmin())
                                <a href="{{ route('teams.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                    Create Your First Team
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Teams I'm a Member Of -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">🤝 Teams I'm Part Of</h3>

                    @if($memberTeams->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($memberTeams as $team)
                                <div class="border rounded-lg p-4 hover:shadow-lg transition-shadow dark:border-slate-800 dark:bg-slate-950">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900 dark:text-slate-100 text-lg">{{ $team->name }}</h4>
                                            <p class="text-xs text-gray-500 dark:text-slate-400">Owner: {{ $team->owner->name }}</p>
                                        </div>
                                    </div>

                                    @if($team->description)
                                        <p class="text-sm text-gray-500 dark:text-slate-400 mb-3 line-clamp-2">{{ $team->description }}</p>
                                    @endif

                                    <div class="text-sm text-gray-500 dark:text-slate-400 mb-3">
                                        <span class="font-medium">{{ $team->members_count }}</span> member{{ $team->members_count !== 1 ? 's' : '' }}
                                    </div>

                                    <a href="{{ route('teams.show', $team) }}" class="block text-center px-3 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                        View Team
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-slate-400 text-center py-4">You're not a member of any teams yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

