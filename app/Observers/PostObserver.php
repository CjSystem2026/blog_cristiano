<?php

namespace App\Observers;

use App\Models\Post;
use App\Models\User;
use App\Notifications\NewPostPublishedNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class PostObserver
{
    /**
     * Handle the Post "created" event.
     */
    public function created(Post $post): void
    {
        $this->clearCache();

        if ($post->status === 'published') {
            $this->notifyUsers($post);
        }
    }

    /**
     * Handle the Post "updated" event.
     */
    public function updated(Post $post): void
    {
        $this->clearCache($post->slug);

        // Notificar si cambió de draft a published
        if ($post->wasChanged('status') && $post->status === 'published') {
            $this->notifyUsers($post);
        }
    }

    /**
     * Notificar a todos los usuarios excepto al autor.
     */
    private function notifyUsers(Post $post): void
    {
        $users = User::where('id', '!=', $post->user_id)->get();
        Notification::send($users, new NewPostPublishedNotification($post));
    }

    /**
     * Handle the Post "deleted" event.
     */
    public function deleted(Post $post): void
    {
        $this->clearCache($post->slug);
    }

    /**
     * Limpiar los tags de cache relacionados con posts.
     */
    private function clearCache(string $slug = null): void
    {
        // Limpiamos la lista de posts (paginación)
        // Nota: En un entorno real sin tags (como file cache), 
        // a veces es mejor usar un sistema de versiones o simplemente flush si es pequeño.
        // Aquí usamos una aproximación simple.
        Cache::forget('posts.index.page.' . request('page', 1));
        
        if ($slug) {
            Cache::forget('post.show.' . $slug);
        }
        
        // Limpiar home/index general
        Cache::forget('posts.index.all');
    }
}
