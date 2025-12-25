<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Initiate payment checkout
     */
    public function checkout(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'plan' => 'required|in:premium,business',
            'billing_cycle' => 'required|in:monthly,annual',
        ]);
        
        $plan = $validated['plan'];
        $billingCycle = $validated['billing_cycle'];
        
        // Get price from config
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
            'currency' => config('payhere.currency'),
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        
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
        
        // TEST MODE: Simulate instant payment success
        if (config('payhere.test_mode')) {
            return $this->simulateTestPayment($payment, $user);
        }
        
        // Prepare PayHere checkout data
        $checkoutData = $this->preparePayHereCheckout($payment, $user);
        
        return view('payment.checkout', compact('payment', 'checkoutData'));
    }
    
    /**
     * Simulate payment success in test mode
     */
    private function simulateTestPayment(Payment $payment, User $user)
    {
        // Simulate PayHere payment ID
        $payment->update([
            'payment_id' => 'TEST-' . strtoupper(uniqid()),
            'status' => 'completed',
            'paid_at' => now(),
            'payment_data' => [
                'test_mode' => true,
                'simulated_at' => now()->toISOString(),
            ],
        ]);
        
        // Upgrade user subscription
        $user->update([
            'subscription_plan' => $payment->subscription_plan,
            'subscription_started_at' => now(),
            'trial_ends_at' => null,
        ]);
        
        ActivityLog::log(
            'payment_completed',
            'Payment',
            $payment->id,
            "Payment completed (TEST MODE): {$payment->order_id}",
            [
                'payment_id' => $payment->payment_id,
                'amount' => $payment->amount,
                'plan' => $payment->subscription_plan,
                'test_mode' => true,
            ],
            $user
        );
        
        ActivityLog::log(
            'subscription_upgraded',
            'User',
            $user->id,
            "Subscription upgraded to {$payment->subscription_plan} (TEST MODE)",
            [
                'payment_id' => $payment->id,
                'plan' => $payment->subscription_plan,
                'test_mode' => true,
            ],
            $user
        );
        
        return redirect()->route('payment.return', ['order_id' => $payment->order_id])
            ->with('success', 'Payment completed successfully! (Test Mode)');
    }
    
    /**
     * Prepare PayHere checkout data
     */
    private function preparePayHereCheckout(Payment $payment, User $user)
    {
        $merchantId = config('payhere.merchant_id');
        $merchantSecret = config('payhere.merchant_secret');
        $currency = config('payhere.currency');
        
        // Generate MD5 hash
        $hashedSecret = strtoupper(
            md5($merchantSecret)
        );
        
        $amountFormatted = number_format($payment->amount, 2, '.', '');
        
        $hash = strtoupper(
            md5(
                $merchantId .
                $payment->order_id .
                $amountFormatted .
                $currency .
                strtoupper(md5($merchantSecret))
            )
        );
        
        $endpoint = config('payhere.sandbox_mode')
            ? config('payhere.endpoints.checkout.sandbox')
            : config('payhere.endpoints.checkout.live');
        
        // Split user name into first and last name
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0];
        $lastName = isset($nameParts[1]) ? $nameParts[1] : $nameParts[0];
        
        return [
            'merchant_id' => $merchantId,
            'return_url' => config('payhere.return_url'),
            'cancel_url' => config('payhere.cancel_url'),
            'notify_url' => config('payhere.notify_url'),
            'order_id' => $payment->order_id,
            'items' => ucfirst($payment->subscription_plan) . ' Plan - ' . ucfirst($payment->billing_cycle),
            'currency' => $currency,
            'amount' => $amountFormatted,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            'phone' => '0771234567', // Default phone
            'address' => 'Colombo',
            'city' => 'Colombo',
            'country' => 'Sri Lanka',
            'hash' => $hash,
            'endpoint' => $endpoint,
        ];
    }
    
    /**
     * Handle return from PayHere (user redirected back)
     */
    public function return(Request $request)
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
        
        // Payment status will be updated via notify callback
        // Show pending message
        return view('payment.return', compact('payment'));
    }
    
    /**
     * Handle cancel from PayHere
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
        
        return redirect()->route('subscription.plans')
            ->with('error', 'Payment was cancelled.');
    }
    
    /**
     * Handle PayHere notification (webhook)
     */
    public function notify(Request $request)
    {
        Log::info('PayHere Notify:', $request->all());
        
        try {
            // Get PayHere data
            $merchantId = $request->input('merchant_id');
            $orderId = $request->input('order_id');
            $paymentId = $request->input('payment_id');
            $payhereAmount = $request->input('payhere_amount');
            $payhereCurrency = $request->input('payhere_currency');
            $statusCode = $request->input('status_code');
            $md5sig = $request->input('md5sig');
            
            // Verify merchant ID
            if ($merchantId !== config('payhere.merchant_id')) {
                Log::error('PayHere: Invalid merchant ID');
                return response('Invalid merchant', 400);
            }
            
            // Find payment
            $payment = Payment::where('order_id', $orderId)->first();
            
            if (!$payment) {
                Log::error('PayHere: Payment not found', ['order_id' => $orderId]);
                return response('Payment not found', 404);
            }
            
            // Verify hash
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
                    'local' => $localMd5sig,
                    'received' => $md5sig
                ]);
                return response('Invalid signature', 400);
            }
            
            // Update payment
            $payment->update([
                'payment_id' => $paymentId,
                'payhere_order_id' => $orderId,
                'status_code' => $statusCode,
                'md5sig' => $md5sig,
                'payment_data' => $request->all(),
                'card_holder_name' => $request->input('card_holder_name'),
                'card_no' => $request->input('card_no'),
            ]);
            
            // Check status code
            // 2 = Success, 0 = Pending, -1 = Canceled, -2 = Failed, -3 = Chargedback
            if ($statusCode == 2) {
                // Payment successful
                $payment->markAsCompleted($request->all());
                
                // Upgrade user subscription
                $user = $payment->user;
                $user->update([
                    'subscription_plan' => $payment->subscription_plan,
                    'subscription_started_at' => now(),
                    'trial_ends_at' => null,
                ]);
                
                ActivityLog::log(
                    'payment_completed',
                    'Payment',
                    $payment->id,
                    "Payment completed: {$payment->order_id}",
                    [
                        'payment_id' => $paymentId,
                        'amount' => $payhereAmount,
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
                
                Log::info('PayHere: Payment successful', ['order_id' => $orderId]);
            } elseif ($statusCode == 0) {
                // Pending
                Log::info('PayHere: Payment pending', ['order_id' => $orderId]);
            } elseif ($statusCode == -1) {
                // Cancelled
                $payment->markAsCancelled();
                Log::info('PayHere: Payment cancelled', ['order_id' => $orderId]);
            } elseif ($statusCode == -2) {
                // Failed
                $payment->markAsFailed($request->input('status_message'));
                Log::warning('PayHere: Payment failed', ['order_id' => $orderId]);
            } elseif ($statusCode == -3) {
                // Chargedback
                $payment->update(['status' => 'refunded']);
                Log::warning('PayHere: Payment chargedback', ['order_id' => $orderId]);
            }
            
            return response('OK', 200);
            
        } catch (\Exception $e) {
            Log::error('PayHere Notify Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response('Error processing payment', 500);
        }
    }
    
    /**
     * View payment history
     */
    public function history()
    {
        $user = auth()->user();
        
        $payments = $user->payments()
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('payment.history', compact('payments'));
    }
    
    /**
     * View single payment
     */
    public function show(Payment $payment)
    {
        $user = auth()->user();
        
        // Check authorization
        if ($payment->user_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized access to payment.');
        }
        
        return view('payment.show', compact('payment'));
    }
}

