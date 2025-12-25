<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Personal Information
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('personal-info.store') }}">
                        @csrf

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-900 mb-2">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                placeholder="e.g., My Passport, Work ID Card">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Type -->
                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-900 mb-2">Type *</label>
                            <select name="type" id="type" required
                                class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500">
                                <option value="identity" {{ old('type') === 'identity' ? 'selected' : '' }}>Identity (Driver's License, Passport, etc.)</option>
                                <option value="payment" {{ old('type') === 'payment' ? 'selected' : '' }}>Payment (Credit Card, Bank Account, etc.)</option>
                                <option value="address" {{ old('type') === 'address' ? 'selected' : '' }}>Address</option>
                                <option value="contact" {{ old('type') === 'contact' ? 'selected' : '' }}>Contact</option>
                                <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Personal Information Fields -->
                        <div class="mb-6 p-6 bg-gray-50 border-2 border-gray-200 rounded-lg space-y-4">
                            <h3 class="text-base font-bold text-gray-900 mb-4 border-b-2 border-gray-300 pb-2">Personal Information Details</h3>

                            <!-- Full Name -->
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-900 mb-2">Full Name</label>
                                <input type="text" name="data[full_name]" id="full_name" value="{{ old('data.full_name') }}"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Enter full name">
                            </div>

                            <!-- ID Number -->
                            <div>
                                <label for="id_number" class="block text-sm font-medium text-gray-900 mb-2">ID/Document Number</label>
                                <input type="text" name="data[id_number]" id="id_number" value="{{ old('data.id_number') }}"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="e.g., Passport number, Card number, etc.">
                            </div>

                            <!-- Issue Date -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="issue_date" class="block text-sm font-medium text-gray-900 mb-2">Issue Date</label>
                                    <input type="date" name="data[issue_date]" id="issue_date" value="{{ old('data.issue_date') }}"
                                        class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500">
                                </div>

                                <!-- Expiry Date -->
                                <div>
                                    <label for="expiry_date" class="block text-sm font-medium text-gray-900 mb-2">Expiry Date</label>
                                    <input type="date" name="data[expiry_date]" id="expiry_date" value="{{ old('data.expiry_date') }}"
                                        class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500">
                                </div>
                            </div>

                            <!-- Issuing Authority -->
                            <div>
                                <label for="issuing_authority" class="block text-sm font-medium text-gray-900 mb-2">Issuing Authority</label>
                                <input type="text" name="data[issuing_authority]" id="issuing_authority" value="{{ old('data.issuing_authority') }}"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="e.g., Department of Immigration">
                            </div>

                            <!-- Nationality -->
                            <div>
                                <label for="nationality" class="block text-sm font-medium text-gray-900 mb-2">Nationality/Country</label>
                                <input type="text" name="data[nationality]" id="nationality" value="{{ old('data.nationality') }}"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="e.g., Sri Lanka, USA">
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-900 mb-2">Address</label>
                                <textarea name="data[address]" id="address" rows="3"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Enter full address">{{ old('data.address') }}</textarea>
                            </div>

                            <!-- Phone and Email -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-900 mb-2">Phone</label>
                                    <input type="text" name="data[phone]" id="phone" value="{{ old('data.phone') }}"
                                        class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                        placeholder="+94 77 123 4567">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-900 mb-2">Email</label>
                                    <input type="email" name="data[email]" id="email" value="{{ old('data.email') }}"
                                        class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                        placeholder="example@email.com">
                                </div>
                            </div>

                            <!-- Additional Custom Fields -->
                            <div>
                                <label for="custom_field_1" class="block text-sm font-medium text-gray-900 mb-2">Additional Field 1</label>
                                <input type="text" name="data[custom_field_1]" id="custom_field_1" value="{{ old('data.custom_field_1') }}"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Any additional information">
                            </div>

                            <div>
                                <label for="custom_field_2" class="block text-sm font-medium text-gray-900 mb-2">Additional Field 2</label>
                                <input type="text" name="data[custom_field_2]" id="custom_field_2" value="{{ old('data.custom_field_2') }}"
                                    class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Any additional information">
                            </div>

                            <div class="pt-3 border-t-2 border-gray-300">
                                <p class="text-sm text-gray-700 bg-blue-50 border-2 border-blue-200 rounded-md p-3">
                                    <strong class="text-blue-900">📌 Note:</strong> <span class="text-blue-800">All fields above are optional. Fill in only what's relevant for this type of information.</span>
                                </p>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-gray-900 mb-2">Notes (Optional)</label>
                            <textarea name="notes" id="notes" rows="4"
                                class="mt-1 block w-full px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                placeholder="Add any additional notes or reminders...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end gap-3 pt-4 border-t-2 border-gray-200">
                            <a href="{{ route('personal-info.index') }}" class="px-6 py-3 bg-gray-200 text-gray-800 font-bold text-base rounded-md hover:bg-gray-300 transition border-2 border-gray-300">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-bold text-base rounded-md hover:bg-indigo-700 transition border-2 border-indigo-700 shadow-md">
                                Save Personal Information
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Helper Info -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-900 mb-2">💡 Tips:</h3>
                <ul class="space-y-1 text-sm text-blue-800">
                    <li>• <strong>All fields are optional</strong> - Fill in only what you need</li>
                    <li>• <strong>All data is encrypted</strong> - Your information is secure</li>
                    <li>• <strong>Use Additional Fields</strong> for any extra information</li>
                    <li>• <strong>Add Notes</strong> for reminders or context</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

