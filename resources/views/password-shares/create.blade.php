<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            Share Password: {{ $password->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <form method="POST" action="{{ route('password-shares.store', $password) }}">
                        @csrf

                        <!-- User Selection -->
                        <div class="mb-4">
                            <label for="shared_with" class="block text-sm font-medium text-gray-700 dark:text-slate-200">Share With *</label>
                            <select name="shared_with" id="shared_with" required
                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                <option value="">Select a user...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('shared_with') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('shared_with')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Permission -->
                        <div class="mb-4">
                            <label for="permission" class="block text-sm font-medium text-gray-700 dark:text-slate-200">Permission *</label>
                            <select name="permission" id="permission" required
                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                                <option value="view" {{ old('permission', 'view') === 'view' ? 'selected' : '' }}>View Only - Can see the password but cannot edit</option>
                                <option value="edit" {{ old('permission') === 'edit' ? 'selected' : '' }}>Edit - Can view and modify the password</option>
                            </select>
                            @error('permission')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Expiration Date -->
                        <div class="mb-4">
                            <label for="expires_at" class="block text-sm font-medium text-gray-700 dark:text-slate-200">Expiration Date (Optional)</label>
                            <input type="date" name="expires_at" id="expires_at" value="{{ old('expires_at') }}"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                            <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Leave blank for no expiration</p>
                            @error('expires_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('passwords.show', $password) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 dark:border dark:border-slate-700">
                                Cancel
                            </a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Share Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4 dark:bg-blue-500/10 dark:border-blue-500/20">
                <h3 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">🔒 Security Note:</h3>
                <ul class="list-disc list-inside space-y-1 text-sm text-blue-800 dark:text-blue-100/90">
                    <li>The recipient will be able to see and use this password</li>
                    <li>You can revoke access at any time</li>
                    <li>The password data is encrypted during storage and transmission</li>
                    <li>All sharing activities are logged for security auditing</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

