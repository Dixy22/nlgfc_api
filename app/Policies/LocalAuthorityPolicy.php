<?php

namespace App\Policies;

use App\Models\LocalAuthority;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class LocalAuthorityPolicy
{
    use HandlesAuthorization;

    public function before($user, $ability)
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->can('view_any_local_authority');
    }

    public function view(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('view_local_authority');
    }

    public function create(User $user): bool
    {
        return $user->can('create_local_authority');
    }

    public function update(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('update_local_authority');
    }

    public function delete(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('delete_local_authority');
    }

    public function restore(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('restore_local_authority'); // Fixed
    }

    public function forceDelete(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('force_delete_local_authority'); // Fixed
    }

    public function reorder(User $user): bool
    {
        return $user->can('reorder_local_authority');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_local_authority');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_local_authority'); // Fixed
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_local_authority'); // Fixed
    }
}
