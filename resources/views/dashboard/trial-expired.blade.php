<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-slate-100">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            
            <!-- Trial Expired Message -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-inset dark:ring-slate-800">
                <div class="p-8 text-center">
                    <svg class="mx-auto h-16 w-16 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    
                    <h2 class="mt-4 text-2xl font-bold text-gray-900 dark:text-slate-100">Your 30-Day Free Trial Has Ended</h2>
                    
                    <p class="mt-4 text-lg text-gray-600 dark:text-slate-300">
                        Please upgrade to a <strong>Premium</strong> or <strong>Business</strong> plan to continue using our service.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="rounded-lg border-2 border-blue-200 bg-blue-50 p-6 dark:border-blue-500/25 dark:bg-blue-500/10">
                            <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-200">Premium Plan</h3>
                            <ul class="mt-3 space-y-2 text-left text-sm text-blue-800 dark:text-blue-100/90">
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Unlimited passwords
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Store up to 50 personal info entries
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Advanced encryption
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Secure password sharing
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Import and Export
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Priority support
                                </li>
                            </ul>
                            <a href="{{ route('subscription.plans') }}" class="mt-4 block w-full rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
                                Upgrade to Premium
                            </a>
                        </div>

                        <div class="rounded-lg border-2 border-purple-200 bg-purple-50 p-6 dark:border-purple-500/25 dark:bg-purple-500/10">
                            <div class="flex items-center justify-center">
                                <h3 class="text-lg font-semibold text-purple-900 dark:text-purple-200">Business Plan</h3>
                                <span class="ml-2 rounded-full bg-purple-600 px-2 py-1 text-xs font-semibold text-white">RECOMMENDED</span>
                            </div>
                            <ul class="mt-3 space-y-2 text-left text-sm text-purple-800 dark:text-purple-100/90">
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-purple-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Everything in Premium
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-purple-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Unlimited personal info entries
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-purple-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Team Management
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-purple-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Activity Logs
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-purple-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Custom Branding
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-purple-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    24/7 support
                                </li>
                            </ul>
                            <a href="{{ route('subscription.plans') }}" class="mt-4 block w-full rounded-md bg-purple-600 px-4 py-2 text-center text-white hover:bg-purple-700">
                                Upgrade to Business
                            </a>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-500 dark:text-slate-400">
                            Need help? <a href="{{ route('support.create') }}" class="font-medium text-blue-600 hover:text-blue-500">Contact Support</a>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

