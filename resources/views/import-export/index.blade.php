<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            Import & Export Data
        </h2>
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

            @if(session('import_errors') && count(session('import_errors')) > 0)
                <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative dark:bg-yellow-500/10 dark:border-yellow-500/20 dark:text-yellow-200">
                    <p class="font-semibold">Import Warnings:</p>
                    <ul class="list-disc list-inside mt-2">
                        @foreach(session('import_errors') as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Info Banner -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6 dark:bg-blue-500/10 dark:border-blue-500/20">
                <h3 class="font-semibold text-blue-900 mb-2 dark:text-blue-200">📦 Backup & Restore Your Data</h3>
                <p class="text-blue-800 text-sm dark:text-blue-100/90">
                    Export your passwords and personal information to keep backups, or import data from other sources.
                    All exports are encrypted and can be re-imported at any time.
                </p>
                <div class="mt-3 grid grid-cols-2 gap-4">
                    <div class="bg-white p-3 rounded dark:bg-slate-950">
                        <p class="text-xs text-gray-500 dark:text-slate-400">Passwords Stored</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $passwordsCount }}</p>
                    </div>
                    <div class="bg-white p-3 rounded dark:bg-slate-950">
                        <p class="text-xs text-gray-500 dark:text-slate-400">Personal Info Entries</p>
                        <p class="text-2xl font-bold text-green-600">{{ $personalInfoCount }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Export Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">📤 Export Data</h3>
                        
                        <!-- Export Passwords -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-700 dark:text-slate-200 mb-3">Passwords</h4>
                            <div class="space-y-2">
                                <a href="{{ route('export.passwords.csv') }}" 
                                   class="block w-full px-4 py-3 bg-blue-600 text-white text-center rounded-md hover:bg-blue-700 transition">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Export as CSV
                                    </div>
                                    <p class="text-xs mt-1 opacity-90">Compatible with Excel, Google Sheets</p>
                                </a>
                                
                                <a href="{{ route('export.passwords.json') }}" 
                                   class="block w-full px-4 py-3 bg-indigo-600 text-white text-center rounded-md hover:bg-indigo-700 transition">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Export as JSON
                                    </div>
                                    <p class="text-xs mt-1 opacity-90">Structured data format</p>
                                </a>
                            </div>
                        </div>

                        <!-- Export Personal Information -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-700 dark:text-slate-200 mb-3">Personal Information</h4>
                            <a href="{{ route('export.personal-info.json') }}" 
                               class="block w-full px-4 py-3 bg-green-600 text-white text-center rounded-md hover:bg-green-700 transition">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Export Personal Info (JSON)
                                </div>
                            </a>
                        </div>

                        <!-- Export All -->
                        <div class="pt-4 border-t border-gray-200 dark:border-slate-800">
                            <h4 class="font-medium text-gray-700 dark:text-slate-200 mb-3">Complete Backup</h4>
                            <a href="{{ route('export.all.json') }}" 
                               class="block w-full px-4 py-3 bg-purple-600 text-white text-center rounded-md hover:bg-purple-700 transition">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Export Everything (JSON)
                                </div>
                                <p class="text-xs mt-1 opacity-90">All passwords + personal info</p>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Import Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">📥 Import Data</h3>
                        
                        <!-- Import Passwords from CSV -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-700 dark:text-slate-200 mb-3">Import Passwords from CSV</h4>
                            <form action="{{ route('import.passwords.csv') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-blue-400 transition dark:border-slate-700 dark:hover:border-blue-400/70">
                                    <input type="file" name="file" accept=".csv,.txt" required
                                           class="block w-full text-sm text-gray-500 dark:text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-500/10 dark:file:text-blue-200 dark:hover:file:bg-blue-500/15">
                                    <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">
                                        CSV format: Title, Username, Password, Website, Category, Notes, Is Favorite, Created At
                                    </p>
                                </div>
                                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    Import CSV
                                </button>
                            </form>
                        </div>

                        <!-- Import Passwords from JSON -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-700 dark:text-slate-200 mb-3">Import Passwords from JSON</h4>
                            <form action="{{ route('import.passwords.json') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-indigo-400 transition dark:border-slate-700 dark:hover:border-indigo-400/70">
                                    <input type="file" name="file" accept=".json" required
                                           class="block w-full text-sm text-gray-500 dark:text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-500/10 dark:file:text-indigo-200 dark:hover:file:bg-indigo-500/15">
                                </div>
                                <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                    Import JSON
                                </button>
                            </form>
                        </div>

                        <!-- Import Personal Information from JSON -->
                        <div class="pt-4 border-t border-gray-200 dark:border-slate-800">
                            <h4 class="font-medium text-gray-700 dark:text-slate-200 mb-3">Import Personal Information</h4>
                            <form action="{{ route('import.personal-info.json') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-green-400 transition dark:border-slate-700 dark:hover:border-green-400/70">
                                    <input type="file" name="file" accept=".json" required
                                           class="block w-full text-sm text-gray-500 dark:text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 dark:file:bg-green-500/10 dark:file:text-green-200 dark:hover:file:bg-green-500/15">
                                </div>
                                <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                    Import Personal Info
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Notes -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4 dark:bg-yellow-500/10 dark:border-yellow-500/20">
                <h3 class="font-semibold text-yellow-900 mb-2 dark:text-yellow-200">⚠️ Important Notes:</h3>
                <ul class="list-disc list-inside space-y-1 text-sm text-yellow-800 dark:text-yellow-100/90">
                    <li>Exported files contain sensitive data. Store them securely.</li>
                    <li>CSV exports are less secure than JSON as they're human-readable.</li>
                    <li>Imports will respect your plan limits (max passwords/personal info).</li>
                    <li>Duplicate entries may be created if you import the same data twice.</li>
                    <li>Maximum file size for imports: 10 MB.</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

