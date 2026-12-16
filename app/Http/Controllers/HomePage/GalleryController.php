<?php

namespace App\Http\Controllers\HomePage;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Gallery::with('user')
            ->withCount('photos')
            ->where('is_published', true);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('year')) {
            $query->whereYear('event_date', $request->year);
        }

        $galleries = $query
            ->orderByDesc('event_date')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $years = Gallery::where('is_published', true)
            ->whereNotNull('event_date')
            ->selectRaw('YEAR(event_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('pages.landingpage.gallery.index', compact('galleries', 'years'));
    }

    /**
     * Menampilkan seluruh foto di dalam satu album/folder galeri.
     */
    public function show(Gallery $gallery): View
    {
        abort_unless($gallery->is_published, 404);

        $gallery->load(['user', 'photos']);

        $otherGalleries = Gallery::withCount('photos')
            ->where('is_published', true)
            ->where('id', '!=', $gallery->id)
            ->orderByDesc('event_date')
            ->take(3)
            ->get();

        return view('pages.landingpage.gallery.show', compact('gallery', 'otherGalleries'));
    }
}
