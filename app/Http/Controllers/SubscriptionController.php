<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class SubscriptionController extends Controller
{
    public function plans()
    {
        $user = auth()->user();
        
        $plans = [
            'free' => [
                'name' => 'Free Plan',
                'price' => '$0',
                'period' => '30-day trial',
                'features' => [
                    'Store up to 3 passwords',
                    'Store 1 personal info entry',
                    'Basic encryption',
                    '30-day trial access',
                ],
                'limitations' => [
                    'Limited storage',
                    'No sharing',
                    'No import/export',
                ],
            ],
            'premium' => [
                'name' => 'Premium Plan',
                'price' => '$9.99',
                'period' => 'per month',
                'features' => [
                    'Unlimited passwords',
                    'Store up to 50 personal info entries',
                    'Advanced encryption',
                    'Admin Dashboard',
                    'Secure password sharing',
                    'Import and Export',
                    'Priority support',
                ],
                'popular' => true,
            ],
            'business' => [
                'name' => 'Business Plan',
                'price' => '$29.99',
                'period' => 'per month',
                'features' => [
                    'Everything in Premium',
                    'Unlimited personal info entries',
                    'Team Management',
                    'Activity Logs',
                    'Custom Branding',
                    'Import and Export',
                    '24/7 support',
                ],
            ],
        ];
        
        return view('subscriptions.plans', compact('plans', 'user'));
    }
    
    public function upgrade(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'plan' => 'required|in:premium,business',
        ]);
        
        $currentPlan = $user->subscription_plan;
        $newPlan = $validated['plan'];
        
        // Prevent downgrade in this simple implementation
        if ($currentPlan === 'business' && $newPlan === 'premium') {
            return back()->with('error', 'Please contact support to downgrade your plan.');
        }
        
        if ($currentPlan === $newPlan) {
            return back()->with('info', 'You are already on this plan.');
        }
        
        // Update user subscription
        $user->update([
            'subscription_plan' => $newPlan,
            'subscription_started_at' => now(),
            'trial_ends_at' => null, // Clear trial
        ]);
        
        // Log the upgrade
        ActivityLog::log(
            'subscription_upgraded',
            'User',
            $user->id,
            "Upgraded subscription from {$currentPlan} to {$newPlan}",
            [
                'old_plan' => $currentPlan,
                'new_plan' => $newPlan,
                'upgraded_at' => now()->toISOString(),
            ],
            $user
        );
        
        return redirect()->route('subscription.plans')
            ->with('success', "Successfully upgraded to {$newPlan} plan! 🎉");
    }
    
    public function cancel()
    {
        // Placeholder for subscription cancellation
        return view('subscriptions.cancel');
    }
}
