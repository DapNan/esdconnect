<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'content' => 'required|string',
        'commentable_id' => 'required|integer',
        'commentable_type' => 'required|string',
    ]);

    Comment::create([
        'user_id' => auth()->id(),
        'content' => $request->content,
        'parent_id' => $request->parent_id,
        'commentable_id' => $request->commentable_id,
        'commentable_type' => $request->commentable_type,
    ]);

    return back()->with('success', 'Komentar berhasil ditambahkan!');
}


  public function destroy(Comment $comment)
{
    $user = Auth::user();

    // Jika yang login adalah admin → bisa hapus semua
    if ($user->role === 'admin') {
        $comment->delete();
        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    // Jika author → hanya bisa hapus komentarnya sendiri (termasuk balasan)
    if ($comment->user_id === $user->id) {
        $comment->delete();
        return back()->with('success', 'Komentar Anda berhasil dihapus.');
    }

    // Jika bukan pemilik komentar, tolak
    return back()->with('error', 'Anda tidak memiliki izin untuk menghapus komentar ini.');
}

}
