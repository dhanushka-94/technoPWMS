<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
                Support Tickets
            </h2>
            <a href="{{ route('support.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                Create New Ticket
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

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="text-sm text-gray-500 dark:text-slate-400">Total Tickets</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-slate-100">{{ $tickets->total() }}</div>
                </div>
                <div class="bg-yellow-50 overflow-hidden shadow-sm sm:rounded-lg p-4 dark:bg-yellow-500/10 dark:ring-1 dark:ring-inset dark:ring-yellow-500/20">
                    <div class="text-sm text-yellow-700 dark:text-yellow-200">Open</div>
                    <div class="text-2xl font-bold text-yellow-900 dark:text-yellow-100">{{ $openCount }}</div>
                </div>
                <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg p-4 dark:bg-blue-500/10 dark:ring-1 dark:ring-inset dark:ring-blue-500/20">
                    <div class="text-sm text-blue-700 dark:text-blue-200">In Progress</div>
                    <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ $inProgressCount }}</div>
                </div>
                <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg p-4 dark:bg-green-500/10 dark:ring-1 dark:ring-inset dark:ring-green-500/20">
                    <div class="text-sm text-green-700 dark:text-green-200">Resolved</div>
                    <div class="text-2xl font-bold text-green-900 dark:text-green-100">{{ $resolvedCount }}</div>
                </div>
            </div>

            <!-- Tickets List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Your Tickets</h3>

                    @if($tickets->count() > 0)
                        <div class="space-y-4">
                            @foreach($tickets as $ticket)
                                <div class="border rounded-lg p-4 hover:shadow-md transition-shadow dark:border-slate-800 dark:bg-slate-950">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="font-semibold text-lg text-gray-900 dark:text-slate-100">{{ $ticket->subject }}</h4>
                                                <span class="text-sm text-gray-500 dark:text-slate-400">#{{ $ticket->ticket_number }}</span>
                                            </div>
                                            
                                            <p class="text-gray-600 dark:text-slate-300 text-sm mb-3 line-clamp-2">{{ $ticket->message }}</p>
                                            
                                            <div class="flex items-center gap-4 text-sm">
                                                <span class="px-2 py-1 rounded-full font-semibold
                                                    @if($ticket->priority === 'low') bg-gray-100 text-gray-800
                                                    @elseif($ticket->priority === 'medium') bg-blue-100 text-blue-800
                                                    @elseif($ticket->priority === 'high') bg-orange-100 text-orange-800
                                                    @else bg-red-100 text-red-800
                                                    @endif">
                                                    {{ ucfirst($ticket->priority) }}
                                                </span>
                                                
                                                <span class="px-2 py-1 rounded-full font-semibold
                                                    @if($ticket->status === 'open') bg-yellow-100 text-yellow-800
                                                    @elseif($ticket->status === 'in_progress') bg-blue-100 text-blue-800
                                                    @elseif($ticket->status === 'resolved') bg-green-100 text-green-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                                </span>
                                                
                                                @if($ticket->assignedAdmin)
                                                    <span class="text-gray-500 dark:text-slate-400">
                                                        Assigned to: <span class="font-medium">{{ $ticket->assignedAdmin->name }}</span>
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 dark:text-slate-500 italic">Unassigned</span>
                                                @endif
                                                
                                                <span class="text-gray-400 dark:text-slate-500">{{ $ticket->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="ml-4">
                                            <a href="{{ route('support.show', $ticket) }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $tickets->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-slate-100">No support tickets</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Get started by creating a new support ticket.</p>
                            <div class="mt-6">
                                <a href="{{ route('support.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                    Create Ticket
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

