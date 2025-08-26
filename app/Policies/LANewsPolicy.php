<?php

namespace App\Policies;

use App\Models\LANews;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class LANewsPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_la_news');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LANews $laNews): bool
    {
        return $user->can('view_la_news');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_la_news');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LANews $laNews): bool
    {
        return $user->can('update_la_news');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LANews $laNews): bool
    {
        return $user->can('delete_la_news');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_la_news');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LANews $laNews): bool
    {
        return $user->can('restore_la_news');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_la_news');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LANews $laNews): bool
    {
        return $user->can('force_delete_la_news');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_la_news');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_la_news');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, LANews $laNews): bool
    {
        return $user->can('replicate_la_news');
    }
}
