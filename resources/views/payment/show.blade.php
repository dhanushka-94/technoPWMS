<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Payment Receipt
            </h2>
            <a href="{{ route('payment.history') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                ← Back to History
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-lg sm:rounded-lg">
                <!-- Receipt Header -->
                <div class="border-b border-gray-200 bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-8 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold">Payment Receipt</h1>
                            <p class="mt-1 text-indigo-100">Order #{{ $payment->order_id }}</p>
                        </div>
                        <div class="text-right">
                            <div class="inline-flex rounded-full px-4 py-2 text-sm font-semibold bg-white bg-opacity-20">
                                {{ ucfirst($payment->status) }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Receipt Body -->
                <div class="px-6 py-8">
                    <!-- Payment Status Banner -->
                    @if($payment->isCompleted())
                        <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200">
                            <div class="flex">
                                <svg class="h-6 w-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Payment Successful</h3>
                                    <p class="mt-1 text-sm text-green-700">
                                        Your payment was completed on {{ $payment->paid_at->format('M d, Y \a\t h:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($payment->isPending())
                        <div class="mb-6 rounded-lg bg-yellow-50 p-4 border border-yellow-200">
                            <div class="flex">
                                <svg class="h-6 w-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">Payment Pending</h3>
                                    <p class="mt-1 text-sm text-yellow-700">
                                        Your payment is being processed. This may take a few moments.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($payment->isFailed())
                        <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200">
                            <div class="flex">
                                <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Payment Failed</h3>
                                    @if($payment->status_message)
                                        <p class="mt-1 text-sm text-red-700">{{ $payment->status_message }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Payment Details -->
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">Payment Details</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-3">
                                <span class="text-gray-600">Order ID:</span>
                                <span class="font-mono font-semibold text-gray-900">{{ $payment->order_id }}</span>
                            </div>
                            @if($payment->payment_id)
                                <div class="flex justify-between border-b pb-3">
                                    <span class="text-gray-600">PayHere Payment ID:</span>
                                    <span class="font-mono text-sm text-gray-900">{{ $payment->payment_id }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between border-b pb-3">
                                <span class="text-gray-600">Subscription Plan:</span>
                                <span class="font-semibold text-gray-900">{{ ucfirst($payment->subscription_plan) }} Plan</span>
                            </div>
                            <div class="flex justify-between border-b pb-3">
                                <span class="text-gray-600">Billing Cycle:</span>
                                <span class="text-gray-900">{{ ucfirst($payment->billing_cycle) }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-3">
                                <span class="text-gray-600">Payment Date:</span>
                                <span class="text-gray-900">{{ $payment->created_at->format('M d, Y \a\t h:i A') }}</span>
                            </div>
                            @if($payment->card_holder_name)
                                <div class="flex justify-between border-b pb-3">
                                    <span class="text-gray-600">Card Holder:</span>
                                    <span class="text-gray-900">{{ $payment->card_holder_name }}</span>
                                </div>
                            @endif
                            @if($payment->card_no)
                                <div class="flex justify-between border-b pb-3">
                                    <span class="text-gray-600">Card Number:</span>
                                    <span class="font-mono text-gray-900">**** **** **** {{ $payment->card_no }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Amount Breakdown -->
                    <div class="rounded-lg bg-gray-50 p-6">
                        <div class="space-y-3">
                            <div class="flex justify-between text-lg">
                                <span class="font-semibold text-gray-900">Total Amount:</span>
                                <span class="font-bold text-indigo-600">{{ $payment->formatted_amount }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex gap-4">
                        <a href="{{ route('dashboard') }}" class="flex-1 rounded-lg bg-indigo-600 px-4 py-3 text-center font-semibold text-white hover:bg-indigo-700">
                            Go to Dashboard
                        </a>
                        <a href="{{ route('payment.history') }}" class="flex-1 rounded-lg border border-gray-300 px-4 py-3 text-center font-semibold text-gray-700 hover:bg-gray-50">
                            View All Payments
                        </a>
                    </div>
                </div>

                <!-- Receipt Footer -->
                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 text-center text-sm text-gray-500">
                    <p>Questions about this payment? <a href="{{ route('support.create') }}" class="text-indigo-600 hover:text-indigo-800">Contact Support</a></p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

