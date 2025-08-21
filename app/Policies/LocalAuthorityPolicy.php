<?php

namespace App\Policies;

use App\Models\LocalAuthority;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class LocalAuthorityPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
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
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_local_authority');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('restore_local_authority');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_local_authority');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('force_delete_local_authority');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_local_authority');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_local_authority');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, LocalAuthority $localAuthority): bool
    {
        return $user->can('replicate_local_authority');
    }
}
