<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Services\ImageCompressionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminGalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with(['user'])
            ->withCount('photos')
            ->latest('event_date')
            ->latest();

        // Filter pencarian judul kegiatan
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter status publikasi
        if ($request->filled('status')) {
            if ($request->input('status') === 'published') {
                $query->where('is_published', true);
            } elseif ($request->input('status') === 'draft') {
                $query->where('is_published', false);
            }
        }

        $galleries = $query->paginate(9)->withQueryString();

        return view('pages.admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('pages.admin.gallery.create');
    }

    public function store(Request $request, ImageCompressionService $compressor)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:30720'],
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:30720'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'photos.required' => 'Minimal unggah 1 foto dokumentasi kegiatan.',
            'photos.*.image' => 'Semua berkas galeri harus berupa gambar (JPG, PNG, atau WebP).',
            'photos.*.max' => 'Ukuran setiap foto maksimal 30 MB.',
            'cover_image.max' => 'Ukuran foto sampul maksimal 30 MB.',
        ]);

        DB::transaction(function () use ($request, $validated, $compressor) {
            // Buat slug unik
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Gallery::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $gallery = Gallery::create([
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'cover_image' => null,
                'event_date' => $validated['event_date'] ?? now()->toDateString(),
                'is_published' => $request->boolean('is_published', true),
            ]);

            // Kompres & simpan foto sampul jika diunggah manual
            $coverPath = null;
            if ($request->hasFile('cover_image')) {
                $coverName = 'cover-' . Str::random(10);
                $coverPath = $compressor->storeCompressedWebp(
                    $request->file('cover_image'),
                    'galleries/covers',
                    $coverName
                );
                $gallery->update(['cover_image' => $coverPath]);
            }

            // Kompres & simpan seluruh foto kegiatan
            foreach ($request->file('photos') as $index => $photoFile) {
                $photoName = 'photo-' . ($index + 1) . '-' . Str::random(8);
                $path = $compressor->storeCompressedWebp(
                    $photoFile,
                    "galleries/{$gallery->id}",
                    $photoName
                );

                // Jika sampul tidak diisi manual, jadikan foto pertama sebagai sampul otomatis
                if ($index === 0 && is_null($coverPath)) {
                    $gallery->update(['cover_image' => $path]);
                }

                $gallery->photos()->create([
                    'image_path' => $path,
                    'caption' => $validated['captions'][$index] ?? null,
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('admin.galleries.index')
            ->with('status', 'Album galeri dan foto kegiatan berhasil disimpan.');
    }

    public function destroy(Gallery $gallery)
    {
        // Hapus seluruh folder fisik file foto galeri di storage/app/public/galleries/{id}
        Storage::disk('public')->deleteDirectory("galleries/{$gallery->id}");

        // Hapus sampul khusus jika tersimpan di folder galleries/covers
        if ($gallery->cover_image && str_starts_with($gallery->cover_image, 'galleries/covers/')) {
            Storage::disk('public')->delete($gallery->cover_image);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('status', 'Folder galeri dan seluruh foto di dalamnya berhasil dihapus.');
    }
}
