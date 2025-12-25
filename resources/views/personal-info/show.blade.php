<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Personal Information Details
            </h2>
            <div class="flex gap-3">
                @can('update', $personalInformation)
                    <a href="{{ route('personal-info.edit', $personalInformation) }}" class="px-6 py-3 bg-gray-700 text-white font-bold text-base rounded-md hover:bg-gray-800 transition shadow-md border-2 border-gray-800">
                        Edit
                    </a>
                @endcan
                <a href="{{ route('personal-info.index') }}" class="px-6 py-3 bg-gray-200 text-gray-800 font-bold text-base rounded-md hover:bg-gray-300 transition border-2 border-gray-400">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Title and Type -->
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $personalInformation->title }}</h3>
                        <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full mt-2
                            @if($personalInformation->type === 'identity') bg-blue-100 text-blue-800
                            @elseif($personalInformation->type === 'payment') bg-green-100 text-green-800
                            @elseif($personalInformation->type === 'address') bg-purple-100 text-purple-800
                            @elseif($personalInformation->type === 'contact') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($personalInformation->type) }}
                        </span>
                    </div>

                    <!-- Data Display -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Information</label>
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            @php
                                $data = $personalInformation->decrypted_data;
                                $fieldLabels = [
                                    'full_name' => 'Full Name',
                                    'id_number' => 'ID/Document Number',
                                    'issue_date' => 'Issue Date',
                                    'expiry_date' => 'Expiry Date',
                                    'issuing_authority' => 'Issuing Authority',
                                    'nationality' => 'Nationality/Country',
                                    'address' => 'Address',
                                    'phone' => 'Phone',
                                    'email' => 'Email',
                                    'custom_field_1' => 'Additional Field 1',
                                    'custom_field_2' => 'Additional Field 2',
                                ];
                            @endphp
                            
                            @if(is_array($data) && count($data) > 0)
                                <dl class="space-y-3">
                                    @foreach($data as $key => $value)
                                        @if(!empty($value))
                                            <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-2">
                                                <dt class="font-semibold text-gray-700 sm:w-1/3 mb-1 sm:mb-0">
                                                    {{ $fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}:
                                                </dt>
                                                <dd class="text-gray-900 sm:w-2/3 break-words">{{ $value }}</dd>
                                            </div>
                                        @endif
                                    @endforeach
                                </dl>
                            @else
                                <p class="text-gray-500 italic">No information available</p>
                            @endif
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($personalInformation->notes)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <p class="text-gray-700 whitespace-pre-wrap">{{ $personalInformation->notes }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Metadata -->
                    <div class="border-t pt-4 mt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                            <div>
                                <span class="font-semibold">Created:</span> {{ $personalInformation->created_at->format('M d, Y h:i A') }}
                            </div>
                            <div>
                                <span class="font-semibold">Last Updated:</span> {{ $personalInformation->updated_at->format('M d, Y h:i A') }}
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-3 mt-6 pt-6 border-t-2 border-gray-300">
                        @can('delete', $personalInformation)
                            <form action="{{ route('personal-info.destroy', $personalInformation) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this personal information? This action cannot be undone!');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-6 py-3 bg-red-600 text-white font-bold text-base rounded-md hover:bg-red-700 transition shadow-md border-2 border-red-700">
                                    Delete This Information
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

