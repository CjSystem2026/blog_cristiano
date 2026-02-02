<?php

namespace App\Observers;

use App\Models\Comment;
use App\Notifications\NewCommentNotification;

class CommentObserver
{
    /**
     * Handle the Comment "created" event.
     */
    public function created(Comment $comment): void
    {
        // Notificar al autor del post si no es quien comenta
        $postAuthor = $comment->post->author;

        if ($postAuthor->id !== $comment->user_id) {
            $postAuthor->notify(new NewCommentNotification($comment));
        }
    }
}
