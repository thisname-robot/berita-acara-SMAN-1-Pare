<?php

namespace App\Http\Controllers\Writer;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WriterDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Pastikan hanya role writer (atau izinkan admin/editor jika diperlukan)
        abort_if($user->role !== 'writer', 403, 'Akses khusus untuk Jurnalis / Writer.');

        $baseQuery = Article::where('user_id', $user->id);

        $stats = [
            'total'     => (clone $baseQuery)->count(),
            'draft'     => (clone $baseQuery)->where('status', 'draft')->count(),
            'pending'   => (clone $baseQuery)->where('status', 'pending')->count(),
            'revision'  => (clone $baseQuery)->whereIn('status', ['revision_needed', 'rejected'])->count(),
            'published' => (clone $baseQuery)->where('status', 'published')->count(),
            'views'     => (clone $baseQuery)->where('status', 'published')->sum('views_count'),
        ];

        // Artikel yang butuh perhatian segera (Draf & Perlu Revisi dari Editor)
        $actionRequiredArticles = Article::with('category')
            ->where('user_id', $user->id)
            ->whereIn('status', ['draft', 'revision_needed', 'rejected'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Riwayat semua tulisan terbaru milik writer
        $recentArticles = Article::with('category')
            ->where('user_id', $user->id)
            ->when($request->filled('status') && $request->status !== 'all', function ($q) use ($request) {
                if ($request->status === 'revision') {
                    $q->whereIn('status', ['revision_needed', 'rejected']);
                } else {
                    $q->where('status', $request->status);
                }
            })
            ->latest('updated_at')
            ->paginate(8)
            ->withQueryString();

        return view('pages.writer.dashboard.index', compact(
            'user',
            'stats',
            'actionRequiredArticles',
            'recentArticles'
        ));
    }
}
