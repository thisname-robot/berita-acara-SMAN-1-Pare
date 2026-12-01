<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EditorCommentController extends Controller
{
    public function approve(Comment $comment)
    {
        abort_if(!in_array(Auth::user()->role, ['editor', 'admin']), 403);

        $comment->update(['is_approved' => true]);

        return back()->with('status', 'Komentar dari "' . $comment->author_name . '" berhasil disetujui dan ditampilkan.');
    }

    public function destroy(Comment $comment)
    {
        abort_if(!in_array(Auth::user()->role, ['editor', 'admin']), 403);

        $comment->delete();

        return back()->with('status', 'Komentar berhasil ditolak dan dihapus.');
    }
}
