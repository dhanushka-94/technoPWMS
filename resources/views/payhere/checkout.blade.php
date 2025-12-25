<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayHere Checkout - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Complete Your Payment</h1>
                <p class="text-gray-600">You're upgrading to {{ ucfirst($payment->subscription_plan) }} Plan</p>
            </div>

            <!-- Payment Summary Card -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Plan:</span>
                        <span class="font-semibold">{{ ucfirst($payment->subscription_plan) }} Plan</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Billing Cycle:</span>
                        <span class="font-semibold">{{ ucfirst($payment->billing_cycle) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order ID:</span>
                        <span class="font-mono text-sm">{{ $payment->order_id }}</span>
                    </div>
                    <div class="border-t pt-4 flex justify-between text-lg">
                        <span class="font-semibold">Total Amount:</span>
                        <span class="font-bold text-indigo-600">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</span>
                    </div>
                </div>

                <!-- PayHere Payment Form - Auto-submits to PayHere -->
                <form method="post" action="{{ $checkoutData['endpoint'] }}" id="payhere-form">
                    @csrf
                    
                    <!-- Hidden fields for PayHere -->
                    <input type="hidden" name="merchant_id" value="{{ $checkoutData['merchant_id'] }}">
                    <input type="hidden" name="return_url" value="{{ $checkoutData['return_url'] }}">
                    <input type="hidden" name="cancel_url" value="{{ $checkoutData['cancel_url'] }}">
                    <input type="hidden" name="notify_url" value="{{ $checkoutData['notify_url'] }}">
                    <input type="hidden" name="order_id" value="{{ $checkoutData['order_id'] }}">
                    <input type="hidden" name="items" value="{{ $checkoutData['items'] }}">
                    <input type="hidden" name="currency" value="{{ $checkoutData['currency'] }}">
                    <input type="hidden" name="amount" value="{{ $checkoutData['amount'] }}">
                    <input type="hidden" name="first_name" value="{{ $checkoutData['first_name'] }}">
                    <input type="hidden" name="last_name" value="{{ $checkoutData['last_name'] }}">
                    <input type="hidden" name="email" value="{{ $checkoutData['email'] }}">
                    <input type="hidden" name="phone" value="{{ $checkoutData['phone'] }}">
                    <input type="hidden" name="address" value="{{ $checkoutData['address'] }}">
                    <input type="hidden" name="city" value="{{ $checkoutData['city'] }}">
                    <input type="hidden" name="country" value="{{ $checkoutData['country'] }}">
                    <input type="hidden" name="hash" value="{{ $checkoutData['hash'] }}">

                    <!-- Debug Info (Remove in production) -->
                    @if(config('app.debug'))
                    <details class="mb-4 text-xs">
                        <summary class="cursor-pointer text-gray-500 hover:text-gray-700">Show Form Data (Debug)</summary>
                        <div class="mt-2 bg-gray-50 p-4 rounded border border-gray-200 overflow-x-auto">
                            <pre class="text-xs">@json($checkoutData, JSON_PRETTY_PRINT)</pre>
                            <p class="mt-2 text-xs text-red-600">
                                <strong>Security Note:</strong> Hash is generated server-side. Merchant secret is NEVER exposed.
                            </p>
                        </div>
                    </details>
                    @endif

                    <div class="space-y-4">
                        <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg font-semibold text-lg hover:from-indigo-600 hover:to-purple-700 transition transform hover:scale-105">
                            🔒 Pay with PayHere
                        </button>

                        <div class="flex items-center justify-center space-x-4 text-sm text-gray-500">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                <span>Secure Payment</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                                <span>All Cards Accepted</span>
                            </div>
                        </div>

                        <a href="{{ route('subscription.plans') }}" class="block w-full text-center py-3 text-gray-600 hover:text-gray-800">
                            Cancel & Return
                        </a>
                    </div>
                </form>
            </div>

            <!-- Official Test Cards Info (Sandbox Only) -->
            @if(config('payhere.sandbox_mode'))
                <div class="mb-6 p-6 bg-blue-50 rounded-lg border-2 border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Official PayHere Test Cards
                    </h3>
                    <p class="text-sm text-blue-800 mb-4">Use these test cards in the PayHere checkout (Sandbox Mode):</p>
                    <div class="space-y-3">
                        <div class="bg-white p-3 rounded border border-blue-200">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-blue-900">Visa</span>
                                <code class="text-sm bg-blue-100 px-3 py-1 rounded text-blue-800">4916217501611292</code>
                            </div>
                        </div>
                        <div class="bg-white p-3 rounded border border-blue-200">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-blue-900">MasterCard</span>
                                <code class="text-sm bg-blue-100 px-3 py-1 rounded text-blue-800">5307732125531191</code>
                            </div>
                        </div>
                        <div class="bg-white p-3 rounded border border-blue-200">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-blue-900">AMEX</span>
                                <code class="text-sm bg-blue-100 px-3 py-1 rounded text-blue-800">346781005510225</code>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-blue-700 mt-3">
                        <strong>Note:</strong> CVV: Any digits | Expiry: Any future date | Name: Any name
                    </p>
                    <p class="text-xs text-blue-600 mt-2">
                        Source: <a href="https://support.payhere.lk/sandbox-and-testing" target="_blank" class="underline">PayHere Official Documentation</a>
                    </p>
                </div>
            @endif

            <!-- Payment Methods Info -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Accepted Payment Methods</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="flex items-center justify-center p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-semibold text-gray-700">Visa</span>
                    </div>
                    <div class="flex items-center justify-center p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-semibold text-gray-700">MasterCard</span>
                    </div>
                    <div class="flex items-center justify-center p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-semibold text-gray-700">Amex</span>
                    </div>
                    <div class="flex items-center justify-center p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-semibold text-gray-700">eZ Cash</span>
                    </div>
                </div>
                <p class="mt-4 text-sm text-gray-500 text-center">
                    Powered by <strong>PayHere</strong> - Sri Lanka's #1 Payment Gateway
                </p>
            </div>
        </div>
    </div>

    <!-- Auto-submit form after page load (optional - can be removed if you want manual submit) -->
    <script>
        // Optional: Auto-submit after 2 seconds (remove if you want manual submit)
        // document.addEventListener('DOMContentLoaded', function() {
        //     setTimeout(function() {
        //         document.getElementById('payhere-form').submit();
        //     }, 2000);
        // });
    </script>
</body>
</html>

