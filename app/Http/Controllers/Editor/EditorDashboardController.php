<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EditorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_if(!in_array($user->role, ['editor', 'admin']), 403, 'Akses khusus untuk Editor Redaksi.');

        $stats = [
            'pending'   => Article::where('status', 'pending')->count(),
            'revision'  => Article::whereIn('status', ['revision_needed', 'rejected'])->count(),
            'published' => Article::where('status', 'published')->count(),
            'comments'  => Comment::where('is_approved', false)->count(),
        ];

        $categories = Category::orderBy('name')->get();

        $articles = Article::with(['user', 'category'])
            ->when($request->filled('status') && $request->status !== 'all', function ($q) use ($request) {
                if ($request->status === 'revision') {
                    $q->whereIn('status', ['revision_needed', 'rejected']);
                } else {
                    $q->where('status', $request->status);
                }
            }, function ($q) {
                // Default tampilkan semua selain draf pribadi writer
                $q->where('status', '!=', 'draft');
            })
            ->when($request->filled('kategori') && $request->kategori !== 'all', function ($q) use ($request) {
                $q->where('category_id', $request->kategori);
            })
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%');
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status IN ('revision_needed', 'rejected') THEN 1 ELSE 2 END")
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        // Daftar komentar pembaca yang menunggu moderasi
        $pendingComments = Comment::with('article')
            ->where('is_approved', false)
            ->latest()
            ->take(6)
            ->get();

        return view('pages.editor.dashboard', compact(
            'user',
            'stats',
            'categories',
            'articles',
            'pendingComments'
        ));
    }
}
