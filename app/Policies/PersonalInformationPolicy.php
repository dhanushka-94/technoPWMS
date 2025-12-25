<?php

namespace App\Policies;

use App\Models\PersonalInformation;
use App\Models\User;

class PersonalInformationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isUser() || $user->isSuperAdmin();
    }

    public function view(User $user, PersonalInformation $personalInformation): bool
    {
        return $personalInformation->user_id === $user->id || $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isUser() || $user->isSuperAdmin();
    }

    public function update(User $user, PersonalInformation $personalInformation): bool
    {
        return $personalInformation->user_id === $user->id || $user->isSuperAdmin();
    }

    public function delete(User $user, PersonalInformation $personalInformation): bool
    {
        return $personalInformation->user_id === $user->id || $user->isSuperAdmin();
    }

    public function restore(User $user, PersonalInformation $personalInformation): bool
    {
        return $personalInformation->user_id === $user->id || $user->isSuperAdmin();
    }

    public function forceDelete(User $user, PersonalInformation $personalInformation): bool
    {
        return $user->isSuperAdmin();
    }
}
