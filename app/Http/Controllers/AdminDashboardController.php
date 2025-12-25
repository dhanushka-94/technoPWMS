<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\TicketReply;
use App\Models\ActivityLog;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Only admins and super admins can access
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $stats = [
            'total_tickets' => SupportTicket::count(),
            'open_tickets' => SupportTicket::where('status', 'open')->count(),
            'in_progress_tickets' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved_tickets' => SupportTicket::where('status', 'resolved')->count(),
            'my_tickets' => SupportTicket::where('assigned_to', $user->id)->count(),
        ];
        
        if ($user->isSuperAdmin()) {
            $stats['total_users'] = User::count();
            $stats['free_users'] = User::where('subscription_plan', 'free')->count();
            $stats['premium_users'] = User::where('subscription_plan', 'premium')->count();
            $stats['business_users'] = User::where('subscription_plan', 'business')->count();
        }
        
        $tickets = SupportTicket::with('user', 'assignedAdmin')
            ->when($user->isAdmin(), function($query) use ($user) {
                return $query->where(function($q) use ($user) {
                    $q->whereNull('assigned_to')
                      ->orWhere('assigned_to', $user->id);
                });
            })
            ->latest()
            ->paginate(20);
        
        return view('admin.dashboard', compact('stats', 'tickets'));
    }
    
    public function users()
    {
        // Only super admin can manage users
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $users = User::withCount(['passwords', 'personalInformation', 'supportTickets'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.users.index', compact('users'));
    }
    
    public function updateUserStatus(Request $request, User $user)
    {
        // Only super admin can update user status
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);
        
        $user->update(['is_active' => $validated['is_active']]);
        
        ActivityLog::log(
            'user_status_updated',
            'User',
            $user->id,
            "Updated user status for: {$user->name}",
            ['user_id' => $user->id, 'is_active' => $validated['is_active']],
            auth()->user()
        );
        
        return back()->with('success', 'User status updated successfully!');
    }
    
    public function updateUserSubscription(Request $request, User $user)
    {
        // Only super admin can update subscriptions
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'subscription_plan' => 'required|in:free,premium,business',
        ]);
        
        $user->update([
            'subscription_plan' => $validated['subscription_plan'],
            'subscription_started_at' => now(),
        ]);
        
        ActivityLog::log(
            'user_subscription_updated',
            'User',
            $user->id,
            "Updated subscription for: {$user->name} to {$validated['subscription_plan']}",
            ['user_id' => $user->id, 'plan' => $validated['subscription_plan']],
            auth()->user()
        );
        
        return back()->with('success', 'User subscription updated successfully!');
    }
    
    public function subscriptions(Request $request)
    {
        $user = auth()->user();
        
        // Only super admins can access
        if (!$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $query = User::query();
        
        // Filter by subscription plan
        if ($request->filled('plan')) {
            $query->where('subscription_plan', $request->plan);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'trial_active') {
                $query->where('subscription_plan', 'free')
                      ->whereNotNull('trial_ends_at')
                      ->where('trial_ends_at', '>', now());
            } elseif ($request->status === 'trial_expired') {
                $query->where('subscription_plan', 'free')
                      ->whereNotNull('trial_ends_at')
                      ->where('trial_ends_at', '<=', now());
            }
        }
        
        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Exclude super admin and admin roles from list
        $query->where('role', 'user');
        
        $users = $query->orderBy('created_at', 'desc')->paginate(20)->appends($request->except('page'));
        
        // Stats
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'free_users' => User::where('role', 'user')->where('subscription_plan', 'free')->count(),
            'premium_users' => User::where('role', 'user')->where('subscription_plan', 'premium')->count(),
            'business_users' => User::where('role', 'user')->where('subscription_plan', 'business')->count(),
            'trial_active' => User::where('role', 'user')
                                  ->where('subscription_plan', 'free')
                                  ->whereNotNull('trial_ends_at')
                                  ->where('trial_ends_at', '>', now())
                                  ->count(),
            'trial_expired' => User::where('role', 'user')
                                   ->where('subscription_plan', 'free')
                                   ->whereNotNull('trial_ends_at')
                                   ->where('trial_ends_at', '<=', now())
                                   ->count(),
        ];
        
        return view('admin.subscriptions', compact('users', 'stats'));
    }
    
    public function updateSubscriptionAdmin(Request $request, User $targetUser)
    {
        $user = auth()->user();
        
        // Only super admins can update
        if (!$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'subscription_plan' => 'required|in:free,premium,business',
            'trial_days' => 'nullable|integer|min:0|max:365',
            'clear_trial' => 'nullable|boolean',
        ]);
        
        $oldPlan = $targetUser->subscription_plan;
        
        // Update subscription
        $updateData = [
            'subscription_plan' => $validated['subscription_plan'],
        ];
        
        // Handle trial settings
        if (isset($validated['clear_trial']) && $validated['clear_trial']) {
            $updateData['trial_started_at'] = null;
            $updateData['trial_ends_at'] = null;
        } elseif (isset($validated['trial_days']) && $validated['trial_days'] > 0) {
            $updateData['trial_started_at'] = now();
            $updateData['trial_ends_at'] = now()->addDays($validated['trial_days']);
        }
        
        // Set subscription start date if upgrading
        if ($validated['subscription_plan'] !== 'free') {
            $updateData['subscription_started_at'] = now();
            $updateData['trial_started_at'] = null;
            $updateData['trial_ends_at'] = null;
        }
        
        $targetUser->update($updateData);
        
        ActivityLog::log(
            'admin_subscription_changed',
            'User',
            $targetUser->id,
            "Super Admin changed {$targetUser->name}'s subscription from {$oldPlan} to {$validated['subscription_plan']}",
            [
                'user_id' => $targetUser->id,
                'old_plan' => $oldPlan,
                'new_plan' => $validated['subscription_plan'],
                'trial_days' => $validated['trial_days'] ?? null,
                'changed_by' => $user->name,
            ],
            $user
        );
        
        return back()->with('success', "Subscription updated successfully for {$targetUser->name}!");
    }
    
    public function toggleUserStatus(Request $request, User $targetUser)
    {
        $user = auth()->user();
        
        // Only super admins can update
        if (!$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $newStatus = !$targetUser->is_active;
        $targetUser->update(['is_active' => $newStatus]);
        
        ActivityLog::log(
            'admin_user_status_toggled',
            'User',
            $targetUser->id,
            "Super Admin " . ($newStatus ? 'activated' : 'deactivated') . " user: {$targetUser->name}",
            [
                'user_id' => $targetUser->id,
                'new_status' => $newStatus,
                'changed_by' => $user->name,
            ],
            $user
        );
        
        return back()->with('success', "User " . ($newStatus ? 'activated' : 'deactivated') . " successfully!");
    }
}
