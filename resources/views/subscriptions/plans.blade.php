<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Subscription Plans
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Test Mode Banner -->
            @if(config('payhere.test_mode'))
                <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>TEST MODE ACTIVE:</strong> Payments will be simulated instantly. No real transactions will occur. Perfect for testing!
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('info') }}</span>
                </div>
            @endif

            <!-- Current Plan Banner -->
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">Your Current Plan</h3>
                        <p class="text-lg">
                            <span class="font-semibold">{{ ucfirst($user->subscription_plan) }} Plan</span>
                            @if($user->subscription_started_at)
                                <span class="text-indigo-100"> • Started {{ $user->subscription_started_at->format('M d, Y') }}</span>
                            @endif
                        </p>
                        @if($user->isFreePlan() && $user->trial_ends_at)
                            <p class="mt-2 text-sm text-indigo-100">
                                @if($user->isTrialExpired())
                                    ⚠️ Your trial has expired. Upgrade to continue using the service.
                                @else
                                    Trial ends in {{ now()->diffInDays($user->trial_ends_at) }} days ({{ $user->trial_ends_at->format('M d, Y') }})
                                @endif
                            </p>
                        @endif
                    </div>
                    @if($user->isFreePlan() || $user->isPremiumPlan())
                        <div>
                            <span class="inline-block px-4 py-2 bg-white bg-opacity-20 rounded-lg text-sm font-semibold">
                                Ready to upgrade?
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pricing Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- Free Plan -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden {{ $user->isFreePlan() ? 'ring-2 ring-indigo-500' : '' }}">
                    <div class="px-6 py-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plans['free']['name'] }}</h3>
                        <div class="mb-4">
                            <span class="text-4xl font-bold text-gray-900">{{ $plans['free']['price'] }}</span>
                            <span class="text-gray-500 text-sm">/ {{ $plans['free']['period'] }}</span>
                        </div>

                        @if($user->isFreePlan())
                            <div class="mb-6">
                                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold">
                                    Current Plan
                                </span>
                            </div>
                        @endif

                        <ul class="space-y-3 mb-6">
                            @foreach($plans['free']['features'] as $feature)
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-600">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if(isset($plans['free']['limitations']))
                            <div class="pt-4 border-t">
                                <p class="text-xs text-gray-500 mb-2 font-semibold">Limitations:</p>
                                <ul class="space-y-1">
                                    @foreach($plans['free']['limitations'] as $limitation)
                                        <li class="flex items-start">
                                            <svg class="w-4 h-4 text-gray-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            <span class="text-xs text-gray-500">{{ $limitation }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden {{ $user->isPremiumPlan() ? 'ring-2 ring-indigo-500' : '' }} {{ isset($plans['premium']['popular']) ? 'transform scale-105' : '' }}">
                    @if(isset($plans['premium']['popular']))
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-center py-2 text-sm font-semibold">
                            ⭐ Most Popular
                        </div>
                    @endif

                    <div class="px-6 py-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plans['premium']['name'] }}</h3>
                        <div class="mb-4">
                            <span class="text-4xl font-bold text-gray-900">{{ $plans['premium']['price'] }}</span>
                            <span class="text-gray-500 text-sm">/ {{ $plans['premium']['period'] }}</span>
                        </div>

                        @if($user->isPremiumPlan())
                            <div class="mb-6">
                                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold">
                                    Current Plan
                                </span>
                            </div>
                        @elseif($user->isFreePlan())
                            <div class="mb-4 space-y-2">
                                <form action="{{ route('payment.checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="premium">
                                    <input type="hidden" name="billing_cycle" value="monthly">
                                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg font-semibold hover:from-indigo-600 hover:to-purple-700 transition">
                                        Pay Monthly - LKR 2,500
                                    </button>
                                </form>
                                <form action="{{ route('payment.checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="premium">
                                    <input type="hidden" name="billing_cycle" value="annual">
                                    <button type="submit" class="w-full px-6 py-3 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition text-sm">
                                        Pay Annually - LKR 25,000 (Save 2 months)
                                    </button>
                                </form>
                            </div>
                        @endif

                        <ul class="space-y-3">
                            @foreach($plans['premium']['features'] as $feature)
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-600">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Business Plan -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden {{ $user->isBusinessPlan() ? 'ring-2 ring-indigo-500' : '' }}">
                    <div class="px-6 py-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plans['business']['name'] }}</h3>
                        <div class="mb-4">
                            <span class="text-4xl font-bold text-gray-900">{{ $plans['business']['price'] }}</span>
                            <span class="text-gray-500 text-sm">/ {{ $plans['business']['period'] }}</span>
                        </div>

                        @if($user->isBusinessPlan())
                            <div class="mb-6">
                                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold">
                                    Current Plan
                                </span>
                            </div>
                        @elseif(!$user->isBusinessPlan())
                            <div class="mb-4 space-y-2">
                                <form action="{{ route('payment.checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="business">
                                    <input type="hidden" name="billing_cycle" value="monthly">
                                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-lg font-semibold hover:from-purple-600 hover:to-pink-700 transition">
                                        Pay Monthly - LKR 7,500
                                    </button>
                                </form>
                                <form action="{{ route('payment.checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="business">
                                    <input type="hidden" name="billing_cycle" value="annual">
                                    <button type="submit" class="w-full px-6 py-3 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition text-sm">
                                        Pay Annually - LKR 75,000 (Save 2 months)
                                    </button>
                                </form>
                            </div>
                        @endif

                        <ul class="space-y-3">
                            @foreach($plans['business']['features'] as $feature)
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-600">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h3>

                <div class="space-y-6">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">How does the upgrade work?</h4>
                        <p class="text-gray-600">
                            Click the "Upgrade" button on any plan to instantly upgrade your account. Your new features will be available immediately.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Can I downgrade my plan?</h4>
                        <p class="text-gray-600">
                            Please contact support to downgrade your plan. We'll help you through the process and ensure you don't lose any data.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">What happens to my data if I upgrade?</h4>
                        <p class="text-gray-600">
                            All your existing passwords and personal information are preserved when you upgrade. You'll simply gain access to more features and higher limits.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">How do I pay for my subscription?</h4>
                        <p class="text-gray-600">
                            We use PayHere, Sri Lanka's #1 payment gateway. You can pay with Visa, MasterCard, Amex, or mobile wallets. All transactions are secure and encrypted.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Is my payment information secure?</h4>
                        <p class="text-gray-600">
                            Yes! PayHere is PCI DSS Level 1 certified and uses bank-grade encryption. We never store your credit card details on our servers.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Need help choosing?</h4>
                        <p class="text-gray-600">
                            Contact our support team and we'll help you find the perfect plan for your needs.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

