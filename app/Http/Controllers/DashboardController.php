<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Password;
use App\Models\PersonalInformation;
use App\Models\SupportTicket;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check trial status for free users
        if ($user->isFreePlan() && $user->isTrialExpired()) {
            return view('dashboard.trial-expired');
        }
        
        // Admin users get redirected to admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        // Super Admin Dashboard
        if ($user->isSuperAdmin()) {
            return $this->superAdminDashboard();
        }
        
        // Regular User Dashboard
        return $this->userDashboard();
    }
    
    protected function superAdminDashboard()
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_passwords' => Password::count(),
            'total_personal_info' => PersonalInformation::count(),
            'total_tickets' => SupportTicket::count(),
            'open_tickets' => SupportTicket::where('status', 'open')->count(),
            'free_users' => \App\Models\User::where('subscription_plan', 'free')->count(),
            'premium_users' => \App\Models\User::where('subscription_plan', 'premium')->count(),
            'business_users' => \App\Models\User::where('subscription_plan', 'business')->count(),
        ];
        
        $recent_activities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();
        
        $recent_tickets = SupportTicket::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard.super-admin', compact('stats', 'recent_activities', 'recent_tickets'));
    }
    
    protected function userDashboard()
    {
        $user = auth()->user();
        
        $stats = [
            'password_count' => $user->passwords()->count(),
            'password_limit' => $user->getPasswordLimit(),
            'personal_info_count' => $user->personalInformation()->count(),
            'personal_info_limit' => $user->getPersonalInfoLimit(),
            'shared_passwords' => $user->receivedPasswordShares()->where('is_active', true)->count(),
            'active_tickets' => $user->supportTickets()->whereIn('status', ['open', 'in_progress'])->count(),
        ];
        
        $recent_passwords = $user->passwords()
            ->latest()
            ->take(5)
            ->get();
        
        $recent_personal_info = $user->personalInformation()
            ->latest()
            ->take(5)
            ->get();
        
        $trial_info = null;
        if ($user->isFreePlan()) {
            $trial_info = [
                'started' => $user->trial_started_at,
                'ends' => $user->trial_ends_at,
                'days_remaining' => $user->trial_ends_at ? now()->diffInDays($user->trial_ends_at, false) : 30,
            ];
        }
        
        return view('dashboard.user', compact('stats', 'recent_passwords', 'recent_personal_info', 'trial_info'));
    }
}
