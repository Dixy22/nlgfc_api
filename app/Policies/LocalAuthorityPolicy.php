<?php

namespace App\Policies;

use App\Models\LocalAuthority;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class LocalAuthorityPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    use HandlesAuthorization;
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_local_authority');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('view_local_authority');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_local_authority');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('update_local_authority');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('delete_local_authority');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('{{ Restore }}');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('{{ ForceDelete }}');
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
        return $user->can('{{ ForceDeleteAny }}');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('{{ RestoreAny }}');
    }
}
