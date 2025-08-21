<?php

namespace App\Policies;

use App\Models\BoardOfDirector;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class BoardOfDirectorPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_board::of::director');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BoardOfDirector $boardOfDirector): bool
    {
        return $user->can('view_board::of::director');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_board::of::director');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BoardOfDirector $boardOfDirector): bool
    {
        return $user->can('update_board::of::director');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BoardOfDirector $boardOfDirector): bool
    {
        return $user->can('delete_board::of::director');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_board::of::director');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BoardOfDirector $boardOfDirector): bool
    {
        return $user->can('restore_board::of::director');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_board::of::director');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BoardOfDirector $boardOfDirector): bool
    {
        return $user->can('force_delete_board::of::director');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_board::of::director');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_board::of::director');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, BoardOfDirector $boardOfDirector): bool
    {
        return $user->can('replicate_board::of::director');
    }
}
