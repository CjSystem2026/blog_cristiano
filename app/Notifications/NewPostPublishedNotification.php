<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewPostPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public Post $post)
    {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'post',
            'post_id' => $this->post->id,
            'slug' => $this->post->slug,
            'message' => "Nuevo artículo publicado: {$this->post->title}",
        ];
    }
}
