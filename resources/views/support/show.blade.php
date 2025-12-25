<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ticket #{{ $ticket->ticket_number }}
            </h2>
            <a href="{{ route('support.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Back to Tickets
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Ticket Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $ticket->subject }}</h3>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    @if($ticket->priority === 'low') bg-gray-100 text-gray-800
                                    @elseif($ticket->priority === 'medium') bg-blue-100 text-blue-800
                                    @elseif($ticket->priority === 'high') bg-orange-100 text-orange-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($ticket->priority) }} Priority
                                </span>
                                
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    @if($ticket->status === 'open') bg-yellow-100 text-yellow-800
                                    @elseif($ticket->status === 'in_progress') bg-blue-100 text-blue-800
                                    @elseif($ticket->status === 'resolved') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="text-right text-sm text-gray-500">
                            <div>Created {{ $ticket->created_at->format('M d, Y h:i A') }}</div>
                            @if($ticket->assignedAdmin)
                                <div class="mt-1">Assigned to: <span class="font-medium text-gray-700">{{ $ticket->assignedAdmin->name }}</span></div>
                            @else
                                <div class="mt-1 text-gray-400 italic">Unassigned</div>
                            @endif
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <div class="prose max-w-none">
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $ticket->message }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Replies -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Conversation</h4>
                    
                    @if($ticket->replies->count() > 0)
                        <div class="space-y-4">
                            @foreach($ticket->replies as $reply)
                                <div class="border-l-4 pl-4 py-2
                                    {{ $reply->is_staff_reply ? 'border-blue-500 bg-blue-50' : 'border-gray-300 bg-gray-50' }}">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <span class="font-semibold text-gray-900">{{ $reply->user->name }}</span>
                                            @if($reply->is_staff_reply)
                                                <span class="ml-2 px-2 py-1 bg-blue-600 text-white text-xs rounded-full">Staff</span>
                                            @endif
                                        </div>
                                        <span class="text-sm text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700 whitespace-pre-wrap">{{ $reply->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No replies yet. Our support team will respond soon.</p>
                    @endif
                </div>
            </div>

            <!-- Reply Form (Only if not closed) -->
            @if($ticket->status !== 'closed')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-2 border-indigo-200">
                    <div class="p-6 bg-indigo-50">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">💬 Add Your Reply</h4>
                        
                        <form method="POST" action="{{ route('support.reply', $ticket) }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Your Message</label>
                                <textarea name="message" id="message" rows="5" required
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white"
                                    placeholder="Type your reply here...">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-3">
                                <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white text-base font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg transition-all">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                    Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="bg-gray-100 border border-gray-300 rounded-lg p-4 text-center text-gray-600">
                    This ticket is closed. Please create a new ticket if you need further assistance.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

