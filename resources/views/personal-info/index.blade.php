<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
                Personal Information
            </h2>
            @can('create', App\Models\PersonalInformation::class)
                <a href="{{ route('personal-info.create') }}" class="px-6 py-3 bg-indigo-600 border-2 border-indigo-700 rounded-md font-bold text-base text-white hover:bg-indigo-700 transition shadow-lg">
                    Add New Personal Info
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-500/10 dark:border-green-500/20 dark:text-green-200" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Usage Stats -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100">Your Personal Information</h3>
                            <p class="text-sm text-gray-500 dark:text-slate-400">
                                You have {{ $personalInfo->count() }} of {{ auth()->user()->getPersonalInfoLimitDisplay() }} personal info entries
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-indigo-600">{{ $personalInfo->count() }}/{{ auth()->user()->getPersonalInfoLimitDisplay() }}</div>
                            @if(auth()->user()->isFreePlan())
                                <p class="text-xs text-gray-500 dark:text-slate-400">Free Plan</p>
                            @elseif(auth()->user()->isPremiumPlan())
                                <p class="text-xs text-gray-500 dark:text-slate-400">Premium Plan</p>
                            @else
                                <p class="text-xs text-gray-500 dark:text-slate-400">Business Plan</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <form method="GET" action="{{ route('personal-info.index') }}" class="flex gap-4">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title..." class="flex-1 rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500">
                        
                        <select name="type" class="rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                            <option value="">All Types</option>
                            <option value="identity" {{ request('type') === 'identity' ? 'selected' : '' }}>Identity</option>
                            <option value="payment" {{ request('type') === 'payment' ? 'selected' : '' }}>Payment</option>
                            <option value="address" {{ request('type') === 'address' ? 'selected' : '' }}>Address</option>
                            <option value="contact" {{ request('type') === 'contact' ? 'selected' : '' }}>Contact</option>
                            <option value="other" {{ request('type') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>

                        <button type="submit" class="px-6 py-3 bg-gray-800 text-white font-bold text-base rounded-md hover:bg-gray-700 transition shadow-md border-2 border-gray-900 dark:bg-slate-200 dark:text-slate-900 dark:border-slate-300 dark:hover:bg-white">
                            Search
                        </button>
                        
                        @if(request('search') || request('type'))
                            <a href="{{ route('personal-info.index') }}" class="px-6 py-3 bg-gray-200 text-gray-800 font-bold text-base rounded-md hover:bg-gray-300 transition border-2 border-gray-400 dark:bg-slate-950 dark:text-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">
                                Clear
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Personal Info List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    @if($personalInfo->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($personalInfo as $info)
                                <div class="border-2 border-gray-300 rounded-lg p-5 hover:shadow-xl transition-shadow bg-white dark:bg-slate-950 dark:border-slate-800">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900 dark:text-slate-100 text-lg">{{ $info->title }}</h3>
                                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full mt-1
                                                @if($info->type === 'identity') bg-blue-100 text-blue-800
                                                @elseif($info->type === 'payment') bg-green-100 text-green-800
                                                @elseif($info->type === 'address') bg-purple-100 text-purple-800
                                                @elseif($info->type === 'contact') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($info->type) }}
                                            </span>
                                        </div>
                                    </div>

                                    @if($info->notes)
                                        <p class="text-sm text-gray-500 dark:text-slate-400 mb-3 line-clamp-2">{{ Str::limit($info->notes, 80) }}</p>
                                    @endif

                                    <div class="text-xs text-gray-400 dark:text-slate-500 mb-3">
                                        Updated {{ $info->updated_at->diffForHumans() }}
                                    </div>

                                    <div class="flex gap-2 mt-4 pt-3 border-t border-gray-200 dark:border-slate-800">
                                        <a href="{{ route('personal-info.show', $info) }}" class="flex-1 text-center px-4 py-3 bg-indigo-600 text-white font-bold text-base rounded-md hover:bg-indigo-700 transition shadow-md border-2 border-indigo-700">
                                            View
                                        </a>
                                        @can('update', $info)
                                            <a href="{{ route('personal-info.edit', $info) }}" class="flex-1 text-center px-4 py-3 bg-gray-700 text-white font-bold text-base rounded-md hover:bg-gray-800 transition shadow-md border-2 border-gray-800">
                                                Edit
                                            </a>
                                        @endcan
                                        @can('delete', $info)
                                            <form action="{{ route('personal-info.destroy', $info) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full px-4 py-3 bg-red-600 text-white font-bold text-base rounded-md hover:bg-red-700 transition shadow-md border-2 border-red-700">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $personalInfo->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-slate-100">No personal information</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Get started by creating your first personal info entry.</p>
                            @can('create', App\Models\PersonalInformation::class)
                                <div class="mt-6">
                                    <a href="{{ route('personal-info.create') }}" class="px-8 py-4 bg-indigo-600 border-2 border-indigo-700 rounded-lg font-bold text-lg text-white hover:bg-indigo-700 transition shadow-lg inline-block">
                                        Add Your First Personal Info
                                    </a>
                                </div>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

