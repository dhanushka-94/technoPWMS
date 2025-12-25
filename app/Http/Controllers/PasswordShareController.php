<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Password;
use App\Models\PasswordShare;
use App\Models\User;
use App\Models\ActivityLog;

class PasswordShareController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('passwords.index')
                ->with('error', 'Password sharing is only available for Premium and Business plans.');
        }
        
        // Passwords shared by me
        $sharedByMe = PasswordShare::where('shared_by', $user->id)
            ->with(['password', 'sharedWithUser'])
            ->latest()
            ->paginate(10, ['*'], 'shared_by_me');
        
        // Passwords shared with me
        $sharedWithMe = PasswordShare::where('shared_with', $user->id)
            ->where('is_active', true)
            ->with(['password', 'sharedByUser'])
            ->latest()
            ->paginate(10, ['*'], 'shared_with_me');
        
        return view('password-shares.index', compact('sharedByMe', 'sharedWithMe'));
    }
    
    public function create(Password $password)
    {
        $this->authorize('view', $password);
        
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('passwords.index')
                ->with('error', 'Password sharing is only available for Premium and Business plans.');
        }
        
        // Get users to share with (exclude self and already shared users)
        $existingShares = $password->shares()->pluck('shared_with')->toArray();
        $users = User::where('id', '!=', $user->id)
            ->whereNotIn('id', $existingShares)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        
        return view('password-shares.create', compact('password', 'users'));
    }
    
    public function store(Request $request, Password $password)
    {
        $this->authorize('view', $password);
        
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Password sharing is only available for Premium and Business plans.');
        }
        
        $validated = $request->validate([
            'shared_with' => 'required|exists:users,id',
            'permission' => 'required|in:view,edit',
            'expires_at' => 'nullable|date|after:today',
        ]);
        
        // Check if already shared
        $existingShare = PasswordShare::where('password_id', $password->id)
            ->where('shared_with', $validated['shared_with'])
            ->first();
        
        if ($existingShare) {
            return back()->with('error', 'This password is already shared with that user.');
        }
        
        $share = PasswordShare::create([
            'password_id' => $password->id,
            'shared_by' => $user->id,
            'shared_with' => $validated['shared_with'],
            'permission' => $validated['permission'],
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => true,
        ]);
        
        ActivityLog::log(
            'password_shared',
            'PasswordShare',
            $share->id,
            "Shared password '{$password->title}' with " . User::find($validated['shared_with'])->name,
            ['password_id' => $password->id, 'shared_with' => $validated['shared_with']],
            $user
        );
        
        return redirect()->route('password-shares.index')
            ->with('success', 'Password shared successfully!');
    }
    
    public function show(PasswordShare $passwordShare)
    {
        $user = auth()->user();
        
        // Check if user has access to this share
        if ($passwordShare->shared_with !== $user->id && $passwordShare->shared_by !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized access to this shared password.');
        }
        
        $passwordShare->load(['password', 'sharedByUser', 'sharedWithUser']);
        
        return view('password-shares.show', compact('passwordShare'));
    }
    
    public function update(Request $request, PasswordShare $passwordShare)
    {
        $user = auth()->user();
        
        // Only the person who shared can update
        if ($passwordShare->shared_by !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Only the owner can update sharing settings.');
        }
        
        $validated = $request->validate([
            'permission' => 'required|in:view,edit',
            'expires_at' => 'nullable|date|after:today',
            'is_active' => 'required|boolean',
        ]);
        
        $passwordShare->update($validated);
        
        ActivityLog::log(
            'password_share_updated',
            'PasswordShare',
            $passwordShare->id,
            "Updated password share settings",
            ['password_id' => $passwordShare->password_id],
            $user
        );
        
        return back()->with('success', 'Share settings updated successfully!');
    }
    
    public function destroy(PasswordShare $passwordShare)
    {
        $user = auth()->user();
        
        // Only the person who shared or the recipient can revoke
        if ($passwordShare->shared_by !== $user->id && $passwordShare->shared_with !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        ActivityLog::log(
            'password_share_revoked',
            'PasswordShare',
            $passwordShare->id,
            "Revoked password share",
            ['password_id' => $passwordShare->password_id],
            $user
        );
        
        $passwordShare->delete();
        
        return back()->with('success', 'Password sharing revoked successfully!');
    }
}
