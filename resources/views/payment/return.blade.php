<x-guest-layout>
    <div class="min-h-screen bg-gray-100 py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Test Mode Banner -->
            @if(config('payhere.test_mode'))
                <div class="bg-yellow-50 border-2 border-yellow-400 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-yellow-800 font-semibold">TEST MODE ACTIVE</span>
                    </div>
                    <p class="text-yellow-700 text-sm mt-2">Payment was simulated. No real transaction occurred.</p>
                </div>
            @endif

            <!-- Success/Pending Card -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                @if($payment->isCompleted())
                    <!-- Success -->
                    <div class="mb-6">
                        <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
                    <p class="text-gray-600 mb-6">Your subscription has been activated.</p>

                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <p class="text-green-800 font-semibold">Welcome to {{ ucfirst($payment->subscription_plan) }} Plan!</p>
                        <p class="text-green-700 text-sm mt-1">All premium features are now available.</p>
                    </div>
                @else
                    <!-- Pending -->
                    <div class="mb-6">
                        <div class="mx-auto w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Payment Processing</h1>
                    <p class="text-gray-600 mb-6">Your payment is being processed. This may take a few moments.</p>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <p class="text-yellow-800 font-semibold">Please wait...</p>
                        <p class="text-yellow-700 text-sm mt-1">You'll receive an email confirmation once your payment is complete.</p>
                    </div>
                @endif

                <!-- Payment Details -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6 text-left">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Details</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Order ID:</span>
                            <span class="font-mono font-semibold">{{ $payment->order_id }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Plan:</span>
                            <span class="font-semibold">{{ ucfirst($payment->subscription_plan) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Amount:</span>
                            <span class="font-semibold">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Status:</span>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-{{ $payment->status_color }}-100 text-{{ $payment->status_color }}-800">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a href="{{ route('dashboard') }}" class="block w-full py-3 px-6 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg font-semibold hover:from-indigo-600 hover:to-purple-700 transition">
                        Go to Dashboard
                    </a>
                    <a href="{{ route('payment.show', $payment) }}" class="block w-full py-3 px-6 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition">
                        View Payment Receipt
                    </a>
                </div>
            </div>

            <!-- Help Section -->
            <div class="mt-6 text-center text-sm text-gray-600">
                <p>Need help? <a href="{{ route('support.create') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">Contact Support</a></p>
            </div>
        </div>
    </div>
</x-guest-layout>

