<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LAReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class LAReportPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_l::a::report');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LAReport $lAReport): bool
    {
        return $user->can('view_l::a::report');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_l::a::report');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LAReport $lAReport): bool
    {
        return $user->can('update_l::a::report');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LAReport $lAReport): bool
    {
        return $user->can('delete_l::a::report');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_l::a::report');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, LAReport $lAReport): bool
    {
        return $user->can('force_delete_l::a::report');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_l::a::report');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, LAReport $lAReport): bool
    {
        return $user->can('restore_l::a::report');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_l::a::report');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, LAReport $lAReport): bool
    {
        return $user->can('replicate_l::a::report');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_l::a::report');
    }
}
