<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * PayHere Payment Gateway Controller
 * 
 * Follows PayHere Official Checkout API Documentation
 * https://support.payhere.lk/api-&-mobile-sdk/checkout-api
 * 
 * Security Rules:
 * - Merchant secret NEVER exposed to frontend
 * - Hash generation is server-side only
 * - Only notify_url with valid md5sig confirms payment
 */
class PayHereController extends Controller
{
    /**
     * Prepare payment and redirect to PayHere checkout
     * 
     * Route: POST /payhere/pay
     * 
     * This method:
     * 1. Validates payment request
     * 2. Creates payment record in database
     * 3. Generates secure MD5 hash (server-side only)
     * 4. Prepares checkout form data
     * 5. Returns view with auto-submit form to PayHere
     */
    public function pay(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'plan' => 'required|in:premium,business',
            'billing_cycle' => 'required|in:monthly,annual',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = auth()->user();
        $plan = $request->input('plan');
        $billingCycle = $request->input('billing_cycle');

        // Get amount from config
        $amount = config("payhere.plans.{$plan}.{$billingCycle}");

        if (!$amount) {
            return back()->with('error', 'Invalid plan selected.');
        }

        // Create payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'order_id' => Payment::generateOrderId(),
            'subscription_plan' => $plan,
            'billing_cycle' => $billingCycle,
            'amount' => $amount,
            'currency' => config('payhere.currency', 'LKR'),
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Log payment initiation
        ActivityLog::log(
            'payment_initiated',
            'Payment',
            $payment->id,
            "Initiated {$plan} {$billingCycle} payment: {$payment->order_id}",
            [
                'plan' => $plan,
                'billing_cycle' => $billingCycle,
                'amount' => $amount,
            ],
            $user
        );

        // Prepare PayHere checkout data
        $checkoutData = $this->prepareCheckoutData($payment, $user);

        // Return view with auto-submit form
        return view('payhere.checkout', compact('payment', 'checkoutData'));
    }

    /**
     * Handle PayHere server-to-server notification (webhook)
     * 
     * Route: POST /payhere/notify
     * 
     * This is the ONLY reliable way to confirm payment success.
     * PayHere sends this notification after payment processing.
     * 
     * Validation Rules:
     * 1. Verify merchant_id matches
     * 2. Verify md5sig hash
     * 3. Only accept status_code == 2 (Success)
     * 4. Update payment record
     * 5. Activate subscription
     * 
     * IMPORTANT: Never trust return_url for payment confirmation!
     */
    public function notify(Request $request)
    {
        // Log all incoming data for debugging
        Log::info('PayHere Notify Received', $request->all());

        try {
            // Extract PayHere notification data
            $merchantId = $request->input('merchant_id');
            $orderId = $request->input('order_id');
            $paymentId = $request->input('payment_id');
            $payhereAmount = $request->input('payhere_amount');
            $payhereCurrency = $request->input('payhere_currency');
            $statusCode = (int) $request->input('status_code');
            $md5sig = $request->input('md5sig');

            // Step 1: Verify merchant ID
            if ($merchantId !== config('payhere.merchant_id')) {
                Log::error('PayHere: Invalid merchant ID', [
                    'received' => $merchantId,
                    'expected' => config('payhere.merchant_id')
                ]);
                return response('Invalid merchant', 400);
            }

            // Step 2: Find payment record
            $payment = Payment::where('order_id', $orderId)->first();

            if (!$payment) {
                Log::error('PayHere: Payment not found', ['order_id' => $orderId]);
                return response('Payment not found', 404);
            }

            // Step 3: Verify MD5 signature
            // Hash formula: MD5(merchant_id + order_id + payhere_amount + payhere_currency + status_code + MD5(merchant_secret))
            $merchantSecret = config('payhere.merchant_secret');
            $hashedSecret = strtoupper(md5($merchantSecret));

            $localMd5sig = strtoupper(
                md5(
                    $merchantId .
                    $orderId .
                    $payhereAmount .
                    $payhereCurrency .
                    $statusCode .
                    $hashedSecret
                )
            );

            if ($localMd5sig !== $md5sig) {
                Log::error('PayHere: MD5 signature mismatch', [
                    'order_id' => $orderId,
                    'local_hash' => $localMd5sig,
                    'received_hash' => $md5sig
                ]);
                return response('Invalid signature', 400);
            }

            // Step 4: Update payment record with notification data
            $payment->update([
                'payment_id' => $paymentId,
                'payhere_order_id' => $orderId,
                'status_code' => $statusCode,
                'md5sig' => $md5sig,
                'payment_data' => $request->all(),
                'card_holder_name' => $request->input('card_holder_name'),
                'card_no' => $request->input('card_no'),
            ]);

            // Step 5: Process based on status code
            // Status codes: 2 = Success, 0 = Pending, -1 = Canceled, -2 = Failed, -3 = Chargedback
            if ($statusCode === 2) {
                // ✅ PAYMENT SUCCESS - Only mark as completed when status_code == 2
                $this->handlePaymentSuccess($payment, $request);
                Log::info('PayHere: Payment successful', ['order_id' => $orderId]);
            } elseif ($statusCode === 0) {
                // Pending - do nothing, wait for final status
                Log::info('PayHere: Payment pending', ['order_id' => $orderId]);
            } elseif ($statusCode === -1) {
                // Cancelled
                $payment->markAsCancelled();
                Log::info('PayHere: Payment cancelled', ['order_id' => $orderId]);
            } elseif ($statusCode === -2) {
                // Failed
                $payment->markAsFailed($request->input('status_message'));
                Log::warning('PayHere: Payment failed', ['order_id' => $orderId]);
            } elseif ($statusCode === -3) {
                // Chargedback (refunded)
                $payment->update(['status' => 'refunded']);
                Log::warning('PayHere: Payment chargedback', ['order_id' => $orderId]);
            }

            // Always return 200 OK to acknowledge receipt
            return response('OK', 200);

        } catch (\Exception $e) {
            Log::error('PayHere Notify Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return response('Error processing payment', 500);
        }
    }

    /**
     * Handle successful payment
     * 
     * Called only when notify_url confirms payment (status_code == 2)
     */
    private function handlePaymentSuccess(Payment $payment, Request $request)
    {
        // Mark payment as completed
        $payment->markAsCompleted($request->all());

        // Upgrade user subscription
        $user = $payment->user;
        $user->update([
            'subscription_plan' => $payment->subscription_plan,
            'subscription_started_at' => now(),
            'trial_ends_at' => null,
        ]);

        // Log activities
        ActivityLog::log(
            'payment_completed',
            'Payment',
            $payment->id,
            "Payment completed: {$payment->order_id}",
            [
                'payment_id' => $payment->payment_id,
                'amount' => $payment->amount,
                'plan' => $payment->subscription_plan,
            ],
            $user
        );

        ActivityLog::log(
            'subscription_upgraded',
            'User',
            $user->id,
            "Subscription upgraded to {$payment->subscription_plan} via payment",
            [
                'payment_id' => $payment->id,
                'plan' => $payment->subscription_plan,
            ],
            $user
        );
    }

    /**
     * Handle return from PayHere (success page)
     * 
     * Route: GET /payhere/success
     * 
     * IMPORTANT: This is just a UI page. Payment confirmation
     * happens via notify_url. Do NOT trust this for payment status.
     */
    public function success(Request $request)
    {
        $orderId = $request->input('order_id');

        if (!$orderId) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Invalid payment response.');
        }

        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Payment not found.');
        }

        // Show success page
        // Note: Actual payment status is updated via notify_url
        return view('payhere.success', compact('payment'));
    }

    /**
     * Handle cancel from PayHere
     * 
     * Route: GET /payhere/cancel
     */
    public function cancel(Request $request)
    {
        $orderId = $request->input('order_id');

        if ($orderId) {
            $payment = Payment::where('order_id', $orderId)->first();

            if ($payment && $payment->isPending()) {
                $payment->markAsCancelled();

                ActivityLog::log(
                    'payment_cancelled',
                    'Payment',
                    $payment->id,
                    "Payment cancelled: {$payment->order_id}",
                    null,
                    $payment->user
                );
            }
        }

        return view('payhere.cancel', compact('payment'));
    }

    /**
     * Prepare PayHere checkout data
     * 
     * Generates secure MD5 hash following PayHere's official formula:
     * MD5(merchant_id + order_id + amount + currency + MD5(merchant_secret))
     * 
     * All hashes are UPPERCASE as required by PayHere.
     */
    private function prepareCheckoutData(Payment $payment, User $user)
    {
        $merchantId = config('payhere.merchant_id');
        $merchantSecret = config('payhere.merchant_secret');
        $currency = config('payhere.currency', 'LKR');

        // Format amount (2 decimal places, no thousands separator)
        $amountFormatted = number_format($payment->amount, 2, '.', '');

        // Generate MD5 hash for checkout
        // Formula: MD5(merchant_id + order_id + amount + currency + MD5(merchant_secret))
        $hashedSecret = strtoupper(md5($merchantSecret));
        
        $hash = strtoupper(
            md5(
                $merchantId .
                $payment->order_id .
                $amountFormatted .
                $currency .
                $hashedSecret
            )
        );

        // Determine endpoint (sandbox or live)
        $endpoint = config('payhere.sandbox_mode', true)
            ? config('payhere.endpoints.checkout.sandbox', 'https://sandbox.payhere.lk/pay/checkout')
            : config('payhere.endpoints.checkout.live', 'https://www.payhere.lk/pay/checkout');

        // Split user name into first and last name
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0];
        $lastName = isset($nameParts[1]) ? $nameParts[1] : $nameParts[0];

        // Build checkout data array
        return [
            'merchant_id' => $merchantId,
            'return_url' => config('payhere.return_url', url('/payhere/success')),
            'cancel_url' => config('payhere.cancel_url', url('/payhere/cancel')),
            'notify_url' => config('payhere.notify_url', url('/payhere/notify')),
            'order_id' => $payment->order_id,
            'items' => ucfirst($payment->subscription_plan) . ' Plan - ' . ucfirst($payment->billing_cycle),
            'currency' => $currency,
            'amount' => $amountFormatted,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            'phone' => '0771234567', // Default - can be made configurable
            'address' => 'Colombo',
            'city' => 'Colombo',
            'country' => 'Sri Lanka',
            'hash' => $hash, // Server-generated hash (NEVER expose merchant_secret)
            'endpoint' => $endpoint,
        ];
    }
}

