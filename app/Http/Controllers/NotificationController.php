<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    /**
     * Listar notificaciones.
     */
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(20);

        // Marcar todas como leídas al entrar a la vista general (opcional, solicitado por el usuario)
        auth()->user()->unreadNotifications->markAsRead();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Ver una notificación y redirigir.
     */
    public function show(DatabaseNotification $notification)
    {
        $this->authorize('view', $notification);

        $notification->markAsRead();

        $slug = $notification->data['slug'];

        return redirect()->route('posts.show', $slug);
    }
}
