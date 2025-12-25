<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <!-- Cancel Icon -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-4">
                    <svg class="h-10 w-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Cancelled</h2>
                <p class="text-gray-600 mb-6">
                    Your payment was cancelled. No charges were made to your account.
                </p>

                @if(isset($payment) && $payment)
                <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order ID:</span>
                            <span class="font-mono font-semibold">{{ $payment->order_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Plan:</span>
                            <span class="font-semibold">{{ ucfirst($payment->subscription_plan) }} Plan</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Amount:</span>
                            <span class="font-semibold">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</span>
                        </div>
                    </div>
                </div>
                @endif

                <div class="space-y-3">
                    <a href="{{ route('subscription.plans') }}" class="block w-full py-3 px-4 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                        Try Again
                    </a>
                    <a href="{{ route('dashboard') }}" class="block w-full py-3 px-4 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">
                        Go to Dashboard
                    </a>
                </div>

                <p class="mt-6 text-xs text-gray-500">
                    If you have any questions or need assistance, please contact our support team.
                </p>
            </div>
        </div>
    </div>
</body>
</html>

