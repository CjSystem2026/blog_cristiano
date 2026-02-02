<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Comment $comment): bool
    {
        if ($comment->status === 'approved') {
            return true;
        }

        if (!$user) {
            return false;
        }

        return $user->id === $comment->user_id || $user->hasAnyRole(['admin', 'moderator']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Cualquier usuario autenticado puede comentar
    }

    /**
     * Determine whether the user can approve/reject.
     */
    public function manage(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->hasRole('admin') || ($user->id === $comment->user_id && $comment->status === 'pending');
    }
}
