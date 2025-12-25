<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $password->title }}
            </h2>
            <div class="flex space-x-2">
                @if(auth()->user()->isPremiumPlan() || auth()->user()->isBusinessPlan() || auth()->user()->isSuperAdmin())
                    <a href="{{ route('password-shares.create', $password) }}" class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                        </svg>
                        Share
                    </a>
                @endif
                <a href="{{ route('passwords.edit', $password) }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Edit
                </a>
                <form action="{{ route('passwords.destroy', $password) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this password?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    <!-- Title -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $password->title }}</h3>
                            @if($password->is_favorite)
                                <svg class="h-6 w-6 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endif
                        </div>
                        @if($password->category)
                            <span class="mt-2 inline-block rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800">
                                {{ $password->category }}
                            </span>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <!-- Username -->
                        @if($password->username)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Username / Email</label>
                                <div class="mt-1 flex items-center">
                                    <p class="flex-1 rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $password->username }}
                                    </p>
                                    <button 
                                        onclick="copyToClipboard('{{ $password->username }}', this)" 
                                        class="ml-2 inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
                                    >
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <div class="mt-1 flex items-center">
                                <input 
                                    type="password" 
                                    id="password-field" 
                                    value="{{ $password->decrypted_password }}" 
                                    readonly
                                    class="flex-1 rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900"
                                />
                                <button 
                                    onclick="togglePasswordVisibility()" 
                                    class="ml-2 inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
                                >
                                    <svg id="eye-icon" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button 
                                    onclick="copyToClipboard('{{ $password->decrypted_password }}', this)" 
                                    class="ml-2 inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700"
                                >
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Website -->
                        @if($password->website)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Website</label>
                                <div class="mt-1">
                                    <a href="{{ $password->website }}" target="_blank" class="flex items-center text-blue-600 hover:text-blue-500">
                                        {{ $password->website }}
                                        <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Notes -->
                        @if($password->notes)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes</label>
                                <div class="mt-1 rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ $password->notes }}
                                </div>
                            </div>
                        @endif

                        <!-- Metadata -->
                        <div class="border-t border-gray-200 pt-4 mt-6">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-gray-700">Created</p>
                                    <p class="text-gray-500">{{ $password->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-700">Last Updated</p>
                                    <p class="text-gray-500">{{ $password->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-6">
                        <a href="{{ route('passwords.index') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                            <svg class="mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to Passwords
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const field = document.getElementById('password-field');
            if (field.type === 'password') {
                field.type = 'text';
            } else {
                field.type = 'password';
            }
        }

        function copyToClipboard(text, button) {
            navigator.clipboard.writeText(text).then(function() {
                const originalText = button.innerHTML;
                button.innerHTML = '<svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>';
                setTimeout(function() {
                    button.innerHTML = originalText;
                }, 2000);
            });
        }
    </script>
</x-app-layout>

