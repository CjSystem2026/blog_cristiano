<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:5',
        ]);

        $status = 'pending';
        if (auth()->user()->hasAnyRole(['admin', 'moderator'])) {
            $status = 'approved';
        }

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'content' => strip_tags($validated['content']),
            'status' => $status,
        ]);

        return back()->with('success', $status === 'approved' 
            ? 'Comentario publicado.' 
            : 'Tu comentario está pendiente de revisión por un moderador.');
    }

    /**
     * Display a listing for moderation.
     */
    public function index()
    {
        $this->authorize('manage', Comment::class);

        $comments = Comment::with(['user', 'post'])
            ->pending()
            ->latest()
            ->paginate(20);

        return view('admin.comments.index', compact('comments'));
    }

    /**
     * Approve the comment.
     */
    public function approve(Comment $comment)
    {
        $this->authorize('manage', Comment::class);

        $comment->update(['status' => 'approved']);

        return back()->with('success', 'Comentario aprobado.');
    }

    /**
     * Reject the comment.
     */
    public function reject(Comment $comment)
    {
        $this->authorize('manage', Comment::class);

        $comment->update(['status' => 'rejected']);

        return back()->with('success', 'Comentario rechazado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comentario eliminado.');
    }
}
