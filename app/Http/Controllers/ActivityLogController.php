<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check access (Business plan or Super Admin)
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Activity logs are only available for Business plan users.');
        }
        
        $query = ActivityLog::with(['user', 'team']);
        
        // Filter by user (Super Admin only)
        if ($user->isSuperAdmin() && $request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        } elseif (!$user->isSuperAdmin()) {
            // Business users see only their own logs
            $query->where('user_id', $user->id);
        }
        
        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }
        
        // Filter by entity type
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Sort
        $query->orderBy('created_at', 'desc');
        
        // Paginate
        $logs = $query->paginate(50)->appends($request->except('page'));
        
        // Get unique actions and entity types for filters
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $entityTypes = ActivityLog::select('entity_type')->distinct()->whereNotNull('entity_type')->orderBy('entity_type')->pluck('entity_type');
        
        // Get all users for Super Admin filter
        $users = $user->isSuperAdmin() ? User::orderBy('name')->get(['id', 'name', 'email']) : collect();
        
        return view('activity-logs.index', compact('logs', 'actions', 'entityTypes', 'users'));
    }
}
