<?php

namespace App\Policies;

use App\Models\Password;
use App\Models\User;

class PasswordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isUser() || $user->isSuperAdmin();
    }

    public function view(User $user, Password $password): bool
    {
        // Super admin can view all
        if ($user->isSuperAdmin()) {
            return true;
        }
        
        // User can view their own passwords
        if ($password->user_id === $user->id) {
            return true;
        }
        
        // Check if password is shared with user
        $sharedPassword = $password->shares()
            ->where('shared_with', $user->id)
            ->where('is_active', true)
            ->first();
        
        return $sharedPassword && $sharedPassword->isValid();
    }

    public function create(User $user): bool
    {
        return $user->isUser() || $user->isSuperAdmin();
    }

    public function update(User $user, Password $password): bool
    {
        // Super admin can update all
        if ($user->isSuperAdmin()) {
            return true;
        }
        
        // User can update their own passwords
        if ($password->user_id === $user->id) {
            return true;
        }
        
        // Check if password is shared with edit permission
        $sharedPassword = $password->shares()
            ->where('shared_with', $user->id)
            ->where('permission', 'edit')
            ->where('is_active', true)
            ->first();
        
        return $sharedPassword && $sharedPassword->isValid();
    }

    public function delete(User $user, Password $password): bool
    {
        // Only owner and super admin can delete
        return $password->user_id === $user->id || $user->isSuperAdmin();
    }

    public function restore(User $user, Password $password): bool
    {
        return $password->user_id === $user->id || $user->isSuperAdmin();
    }

    public function forceDelete(User $user, Password $password): bool
    {
        return $user->isSuperAdmin();
    }
}
