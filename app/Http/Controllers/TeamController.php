<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\ActivityLog;

class TeamController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Team management is only available for Business plan users.');
        }
        
        // Get teams owned by user
        $ownedTeams = $user->ownedTeams()->withCount('members')->latest()->get();
        
        // Get teams user is a member of
        $memberTeams = $user->teams()->with('owner')->withCount('members')->latest()->get();
        
        return view('teams.index', compact('ownedTeams', 'memberTeams'));
    }

    public function create()
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('teams.index')
                ->with('error', 'Team management is only available for Business plan users.');
        }
        
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Team management is only available for Business plan users.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);
        
        $team = $user->ownedTeams()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);
        
        ActivityLog::log(
            'team_created',
            'Team',
            $team->id,
            "Created team: {$team->name}",
            ['team_id' => $team->id],
            $user
        );
        
        return redirect()->route('teams.show', $team)
            ->with('success', 'Team created successfully!');
    }

    public function show(Team $team)
    {
        $user = auth()->user();
        
        // Check if user has access to this team
        if ($team->owner_id !== $user->id && !$team->members()->where('user_id', $user->id)->exists() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized access to this team.');
        }
        
        $team->load(['owner', 'members.user']);
        $isOwner = $team->owner_id === $user->id;
        
        // Get available users to add (exclude current members)
        $memberUserIds = $team->members()->pluck('user_id')->toArray();
        $memberUserIds[] = $team->owner_id; // Also exclude owner
        
        $availableUsers = User::whereNotIn('id', $memberUserIds)
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        
        return view('teams.show', compact('team', 'isOwner', 'availableUsers'));
    }

    public function edit(Team $team)
    {
        $user = auth()->user();
        
        // Only owner can edit
        if ($team->owner_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Only the team owner can edit team details.');
        }
        
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $user = auth()->user();
        
        // Only owner can update
        if ($team->owner_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Only the team owner can update team details.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'required|boolean',
        ]);
        
        $team->update($validated);
        
        ActivityLog::log(
            'team_updated',
            'Team',
            $team->id,
            "Updated team: {$team->name}",
            ['team_id' => $team->id],
            $user
        );
        
        return redirect()->route('teams.show', $team)
            ->with('success', 'Team updated successfully!');
    }

    public function destroy(Team $team)
    {
        $user = auth()->user();
        
        // Only owner can delete
        if ($team->owner_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Only the team owner can delete the team.');
        }
        
        $teamName = $team->name;
        
        ActivityLog::log(
            'team_deleted',
            'Team',
            $team->id,
            "Deleted team: {$teamName}",
            ['team_id' => $team->id, 'team_name' => $teamName],
            $user
        );
        
        $team->delete();
        
        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully!');
    }
    
    public function addMember(Request $request, Team $team)
    {
        $user = auth()->user();
        
        // Only owner can add members
        if ($team->owner_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Only the team owner can add members.');
        }
        
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin,member',
        ]);
        
        // Check if user is already a member
        if ($team->members()->where('user_id', $validated['user_id'])->exists()) {
            return back()->with('error', 'This user is already a team member.');
        }
        
        // Check if user is the owner
        if ($team->owner_id === $validated['user_id']) {
            return back()->with('error', 'The team owner is already part of the team.');
        }
        
        $member = $team->members()->create([
            'user_id' => $validated['user_id'],
            'role' => $validated['role'],
            'joined_at' => now(),
        ]);
        
        $addedUser = User::find($validated['user_id']);
        
        ActivityLog::log(
            'team_member_added',
            'TeamMember',
            $member->id,
            "Added {$addedUser->name} to team: {$team->name}",
            ['team_id' => $team->id, 'user_id' => $validated['user_id'], 'role' => $validated['role']],
            $user,
            $team->id
        );
        
        return back()->with('success', 'Team member added successfully!');
    }
    
    public function removeMember(Request $request, Team $team, TeamMember $member)
    {
        $user = auth()->user();
        
        // Only owner or the member themselves can remove
        if ($team->owner_id !== $user->id && $member->user_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized to remove this member.');
        }
        
        $removedUser = $member->user;
        
        ActivityLog::log(
            'team_member_removed',
            'TeamMember',
            $member->id,
            "Removed {$removedUser->name} from team: {$team->name}",
            ['team_id' => $team->id, 'user_id' => $member->user_id],
            $user,
            $team->id
        );
        
        $member->delete();
        
        return back()->with('success', 'Team member removed successfully!');
    }
    
    public function updateMemberRole(Request $request, Team $team, TeamMember $member)
    {
        $user = auth()->user();
        
        // Only owner can update roles
        if ($team->owner_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'Only the team owner can update member roles.');
        }
        
        $validated = $request->validate([
            'role' => 'required|in:admin,member',
        ]);
        
        $member->update(['role' => $validated['role']]);
        
        ActivityLog::log(
            'team_member_role_updated',
            'TeamMember',
            $member->id,
            "Updated {$member->user->name}'s role to {$validated['role']} in team: {$team->name}",
            ['team_id' => $team->id, 'user_id' => $member->user_id, 'role' => $validated['role']],
            $user,
            $team->id
        );
        
        return back()->with('success', 'Member role updated successfully!');
    }
}
