<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-slate-100">
                {{ __('Password Manager') }}
            </h2>
            <a href="{{ route('passwords.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                New Password
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <!-- Search and Filter -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <form action="{{ route('passwords.search') }}" method="GET" class="flex flex-col gap-4 md:flex-row">
                        <div class="flex-1">
                            <input 
                                type="text" 
                                name="q" 
                                value="{{ $query ?? '' }}" 
                                placeholder="Search passwords..."
                                class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                            />
                        </div>
                        <div class="w-full md:w-48">
                            <select 
                                name="category" 
                                class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                            >
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ isset($category) && $category === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 dark:bg-slate-200 dark:text-slate-900 dark:hover:bg-white">
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Search
                        </button>
                    </form>
                </div>
            </div>

            <!-- Passwords List -->
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 dark:bg-green-500/10">
                    <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 dark:bg-red-500/10">
                    <p class="text-sm text-red-800 dark:text-red-200">{{ session('error') }}</p>
                </div>
            @endif

            @if($passwords->count() > 0)
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <ul role="list" class="divide-y divide-gray-200 dark:divide-slate-800">
                        @foreach($passwords as $password)
                            <li class="p-4 hover:bg-gray-50 dark:hover:bg-slate-800/60">
                                <div class="flex items-center justify-between">
                                    <div class="flex min-w-0 flex-1 items-center">
                                        <!-- Favorite Star -->
                                        <form action="{{ route('passwords.toggle-favorite', $password) }}" method="POST" class="mr-4">
                                            @csrf
                                            <button type="submit" class="text-gray-400 hover:text-yellow-400 dark:text-slate-500 dark:hover:text-yellow-300">
                                                @if($password->is_favorite)
                                                    <svg class="h-6 w-6 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @else
                                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                                    </svg>
                                                @endif
                                            </button>
                                        </form>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center">
                                                <p class="truncate text-sm font-medium text-blue-600">
                                                    {{ $password->title }}
                                                </p>
                                                @if($password->category)
                                                    <span class="ml-2 inline-flex rounded-full bg-blue-100 px-2 text-xs font-semibold leading-5 text-blue-800 dark:bg-blue-500/15 dark:text-blue-200">
                                                        {{ $password->category }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="mt-1 flex items-center">
                                                @if($password->username)
                                                    <p class="text-sm text-gray-500 dark:text-slate-400">{{ $password->username }}</p>
                                                @endif
                                                @if($password->website)
                                                    <p class="ml-2 text-sm text-gray-500 dark:text-slate-400">• {{ $password->website }}</p>
                                                @endif
                                            </div>
                                            <p class="mt-1 text-xs text-gray-400 dark:text-slate-500">
                                                Created {{ $password->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex space-x-2">
                                        <a href="{{ route('passwords.show', $password) }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 border border-gray-300 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 dark:border-slate-700">
                                            View
                                        </a>
                                        <a href="{{ route('passwords.edit', $password) }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                            Edit
                                        </a>
                                        <form action="{{ route('passwords.destroy', $password) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this password?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $passwords->links() }}
                </div>
            @else
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-slate-100">No passwords</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Get started by creating a new password.</p>
                        <div class="mt-6">
                            <a href="{{ route('passwords.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                New Password
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

