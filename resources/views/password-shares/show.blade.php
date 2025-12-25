<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
                Shared Password Details
            </h2>
            <a href="{{ route('password-shares.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 dark:border dark:border-slate-700">
                Back to Shared Passwords
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-500/10 dark:border-green-500/20 dark:text-green-200">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Share Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Share Information</h3>
                    
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Shared By</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">
                                {{ $passwordShare->sharedByUser->name }}<br>
                                <span class="text-gray-500 dark:text-slate-400">{{ $passwordShare->sharedByUser->email }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Shared With</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">
                                {{ $passwordShare->sharedWithUser->name }}<br>
                                <span class="text-gray-500 dark:text-slate-400">{{ $passwordShare->sharedWithUser->email }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Permission</dt>
                            <dd class="mt-1">
                                <span class="px-2 py-1 text-xs rounded-full {{ $passwordShare->permission === 'edit' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst($passwordShare->permission) }}
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Status</dt>
                            <dd class="mt-1">
                                <span class="px-2 py-1 text-xs rounded-full {{ $passwordShare->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $passwordShare->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Shared On</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">{{ $passwordShare->created_at->format('M d, Y h:i A') }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-slate-400">Expires</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-slate-100">
                                {{ $passwordShare->expires_at ? $passwordShare->expires_at->format('M d, Y') : 'Never' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Password Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Password Details</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500 dark:text-slate-400">Title</label>
                            <p class="mt-1 text-gray-900 dark:text-slate-100">{{ $passwordShare->password->title }}</p>
                        </div>

                        @if($passwordShare->password->username)
                            <div>
                                <label class="text-sm font-medium text-gray-500 dark:text-slate-400">Username</label>
                                <p class="mt-1 text-gray-900 dark:text-slate-100 font-mono">{{ $passwordShare->password->username }}</p>
                            </div>
                        @endif

                        <div>
                            <label class="text-sm font-medium text-gray-500 dark:text-slate-400">Password</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input type="password" id="password-field" value="{{ $passwordShare->password->decrypted_password }}" readonly
                                    class="flex-1 font-mono bg-gray-50 border border-gray-300 rounded px-3 py-2 dark:bg-slate-950 dark:border-slate-700 dark:text-slate-100">
                                <button onclick="togglePassword()" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 dark:bg-slate-200 dark:text-slate-900 dark:hover:bg-white">
                                    Show
                                </button>
                                <button onclick="copyPassword()" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                    Copy
                                </button>
                            </div>
                        </div>

                        @if($passwordShare->password->website)
                            <div>
                                <label class="text-sm font-medium text-gray-500 dark:text-slate-400">Website</label>
                                <p class="mt-1">
                                    <a href="{{ $passwordShare->password->website }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        {{ $passwordShare->password->website }}
                                    </a>
                                </p>
                            </div>
                        @endif

                        @if($passwordShare->password->notes)
                            <div>
                                <label class="text-sm font-medium text-gray-500 dark:text-slate-400">Notes</label>
                                <p class="mt-1 text-gray-700 dark:text-slate-300 whitespace-pre-wrap">{{ $passwordShare->password->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($passwordShare->shared_by === auth()->id())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Manage Share</h3>
                        <form action="{{ route('password-shares.destroy', $passwordShare) }}" method="POST" onsubmit="return confirm('Revoke this password share?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                Revoke Access
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function togglePassword() {
            const field = document.getElementById('password-field');
            const btn = event.target;
            if (field.type === 'password') {
                field.type = 'text';
                btn.textContent = 'Hide';
            } else {
                field.type = 'password';
                btn.textContent = 'Show';
            }
        }

        function copyPassword() {
            const field = document.getElementById('password-field');
            field.select();
            field.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(field.value);
            
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = 'Copied!';
            btn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
            btn.classList.add('bg-green-600', 'hover:bg-green-700');
            
            setTimeout(() => {
                btn.textContent = originalText;
                btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                btn.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
            }, 2000);
        }
    </script>
</x-app-layout>

