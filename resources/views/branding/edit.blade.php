<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            Custom Branding
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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

            <!-- Info Banner -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 dark:bg-blue-500/10 dark:border-blue-500/20">
                <h3 class="font-semibold text-blue-900 mb-2 dark:text-blue-200">🎨 Customize Your Experience</h3>
                <p class="text-blue-800 text-sm dark:text-blue-100/90">
                    Personalize the application with your company branding. Upload your logo, set custom colors, and more.
                </p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-6">
                    <form action="{{ route('branding.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Company Name -->
                        <div class="mb-6">
                            <label for="company_name" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">
                                Company Name
                            </label>
                            <input type="text" name="company_name" id="company_name" 
                                   value="{{ old('company_name', $branding->company_name) }}"
                                   class="block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                   placeholder="Your Company Name">
                            @error('company_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Logo Upload -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">
                                Company Logo
                            </label>
                            
                            @if($branding->logo_path)
                                <div class="mb-3 p-4 bg-gray-50 rounded-lg dark:bg-slate-950 dark:border dark:border-slate-800">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <img src="{{ Storage::url($branding->logo_path) }}" 
                                                 alt="Logo" 
                                                 class="h-16 w-auto object-contain">
                                            <div class="ml-4">
                                                <p class="text-sm font-medium text-gray-900 dark:text-slate-100">Current Logo</p>
                                                <p class="text-xs text-gray-500 dark:text-slate-400">{{ basename($branding->logo_path) }}</p>
                                            </div>
                                        </div>
                                        <form action="{{ route('branding.delete-logo') }}" method="POST" class="inline"
                                              onsubmit="return confirm('Remove this logo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-indigo-400 transition dark:border-slate-700 dark:hover:border-indigo-400/70">
                                <input type="file" name="logo" accept="image/png,image/jpeg,image/jpg"
                                       class="block w-full text-sm text-gray-500 dark:text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-500/10 dark:file:text-indigo-200 dark:hover:file:bg-indigo-500/15">
                                <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">PNG, JPG, JPEG up to 2MB</p>
                            </div>
                            @error('logo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Favicon Upload -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">
                                Favicon
                            </label>
                            
                            @if($branding->favicon_path)
                                <div class="mb-3 p-4 bg-gray-50 rounded-lg dark:bg-slate-950 dark:border dark:border-slate-800">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <img src="{{ Storage::url($branding->favicon_path) }}" 
                                                 alt="Favicon" 
                                                 class="h-8 w-8 object-contain">
                                            <div class="ml-4">
                                                <p class="text-sm font-medium text-gray-900 dark:text-slate-100">Current Favicon</p>
                                                <p class="text-xs text-gray-500 dark:text-slate-400">{{ basename($branding->favicon_path) }}</p>
                                            </div>
                                        </div>
                                        <form action="{{ route('branding.delete-favicon') }}" method="POST" class="inline"
                                              onsubmit="return confirm('Remove this favicon?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-indigo-400 transition dark:border-slate-700 dark:hover:border-indigo-400/70">
                                <input type="file" name="favicon" accept="image/png,.ico"
                                       class="block w-full text-sm text-gray-500 dark:text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-500/10 dark:file:text-indigo-200 dark:hover:file:bg-indigo-500/15">
                                <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">PNG or ICO up to 512KB (recommended: 32x32px or 16x16px)</p>
                            </div>
                            @error('favicon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Color Customization -->
                        <div class="mb-6">
                            <h4 class="text-md font-medium text-gray-900 dark:text-slate-100 mb-4">Color Theme</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Primary Color -->
                                <div>
                                    <label for="primary_color" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">
                                        Primary Color
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <input type="color" name="primary_color" id="primary_color" 
                                               value="{{ old('primary_color', $branding->primary_color ?? '#3B82F6') }}"
                                               class="h-10 w-20 rounded border border-gray-300 cursor-pointer dark:border-slate-700">
                                        <input type="text" 
                                               value="{{ old('primary_color', $branding->primary_color ?? '#3B82F6') }}"
                                               onchange="document.getElementById('primary_color').value = this.value"
                                               oninput="document.getElementById('primary_color').value = this.value"
                                               class="flex-1 rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                               pattern="^#[0-9A-Fa-f]{6}$"
                                               placeholder="#3B82F6">
                                    </div>
                                    @error('primary_color')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Secondary Color -->
                                <div>
                                    <label for="secondary_color" class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-2">
                                        Secondary Color
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <input type="color" name="secondary_color" id="secondary_color" 
                                               value="{{ old('secondary_color', $branding->secondary_color ?? '#10B981') }}"
                                               class="h-10 w-20 rounded border border-gray-300 cursor-pointer dark:border-slate-700">
                                        <input type="text" 
                                               value="{{ old('secondary_color', $branding->secondary_color ?? '#10B981') }}"
                                               onchange="document.getElementById('secondary_color').value = this.value"
                                               oninput="document.getElementById('secondary_color').value = this.value"
                                               class="flex-1 rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                               pattern="^#[0-9A-Fa-f]{6}$"
                                               placeholder="#10B981">
                                    </div>
                                    @error('secondary_color')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg dark:bg-slate-950 dark:border dark:border-slate-800">
                            <h4 class="text-sm font-medium text-gray-700 dark:text-slate-200 mb-3">Preview</h4>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div id="primary-preview" 
                                         style="background-color: {{ $branding->primary_color ?? '#3B82F6' }}"
                                         class="w-12 h-12 rounded border border-gray-300 dark:border-slate-700"></div>
                                    <span class="text-sm text-gray-600 dark:text-slate-300">Primary</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div id="secondary-preview" 
                                         style="background-color: {{ $branding->secondary_color ?? '#10B981' }}"
                                         class="w-12 h-12 rounded border border-gray-300 dark:border-slate-700"></div>
                                    <span class="text-sm text-gray-600 dark:text-slate-300">Secondary</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Save Branding Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Usage Note -->
            <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4 dark:bg-green-500/10 dark:border-green-500/20">
                <h3 class="font-semibold text-green-900 dark:text-green-200 mb-2 flex items-center gap-2">
                    <span class="text-2xl">✅</span> Branding Active!
                </h3>
                <p class="text-green-800 dark:text-green-100/90 text-sm mb-2">
                    Your custom branding is now live and applied throughout the application!
                </p>
                <ul class="text-green-700 dark:text-green-100/90 text-sm space-y-1 ml-4">
                    <li>✓ Logo appears in navigation bar and login pages</li>
                    <li>✓ Favicon shows in browser tab</li>
                    <li>✓ Company name in page titles</li>
                    <li>✓ Custom colors applied to buttons and links</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Live color preview
        document.getElementById('primary_color').addEventListener('input', function(e) {
            document.getElementById('primary-preview').style.backgroundColor = e.target.value;
        });
        
        document.getElementById('secondary_color').addEventListener('input', function(e) {
            document.getElementById('secondary-preview').style.backgroundColor = e.target.value;
        });
    </script>
</x-app-layout>

