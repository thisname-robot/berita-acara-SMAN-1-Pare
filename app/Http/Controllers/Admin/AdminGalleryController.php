<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class AdminGalleryController extends Controller
{
    /**
     * Menampilkan daftar folder/album galeri kegiatan.
     */
    public function index(Request $request)
    {
        $query = Gallery::with(['user'])
            ->withCount('photos')
            ->latest('event_date')
            ->latest();

        // Filter pencarian judul kegiatan atau deskripsi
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

    /**
     * Menampilkan form pembuatan folder galeri baru.
     */
    public function create()
    {
        return view('pages.admin.gallery.create');
    }

    /**
     * Menyimpan folder galeri baru beserta banyak foto terkompresi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:30720'], // max 30 MB
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:30720'], // max 30 MB
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'photos.required' => 'Minimal unggah 1 foto dokumentasi kegiatan.',
            'photos.*.image' => 'Semua berkas galeri harus berupa gambar (JPG, PNG, atau WebP).',
            'photos.*.max' => 'Ukuran setiap foto maksimal 30 MB.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            // Buat slug unik
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Gallery::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            // Simpan foto sampul khusus jika diunggah manual
            $coverPath = null;
            if ($request->hasFile('cover_image')) {
                $coverPath = $this->storeCompressedWebp(
                    $request->file('cover_image'),
                    'galleries/covers',
                    'cover-'.Str::random(10)
                );
            }

            $gallery = Gallery::create([
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'cover_image' => $coverPath,
                'event_date' => $validated['event_date'] ?? now()->toDateString(),
                'is_published' => $request->boolean('is_published', true),
            ]);

            // Simpan seluruh foto kegiatan dengan kompresi otomatis
            foreach ($request->file('photos') as $index => $photoFile) {
                $path = $this->storeCompressedWebp(
                    $photoFile,
                    "galleries/{$gallery->id}",
                    'photo-'.($index + 1).'-'.Str::random(8)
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

    /**
     * Menampilkan form edit folder galeri dan kelola foto di dalamnya.
     */
    public function edit(Gallery $gallery)
    {
        $gallery->load('photos');

        return view('pages.admin.gallery.edit', compact('gallery'));
    }

    /**
     * Memperbarui informasi folder galeri, sampul, caption foto lama,
     * menghapus foto tertentu, dan menambah foto baru.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:30720'],
            // Foto lama yang ingin diupdate caption-nya (key = id foto)
            'existing_captions' => ['nullable', 'array'],
            'existing_captions.*' => ['nullable', 'string', 'max:255'],
            // Array ID foto lama yang ingin dihapus
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['integer', 'exists:gallery_photos,id'],
            // Foto baru yang ingin ditambahkan ke folder ini
            'new_photos' => ['nullable', 'array'],
            'new_photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:30720'],
            'new_captions' => ['nullable', 'array'],
            'new_captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'new_photos.*.image' => 'Semua berkas foto baru harus berupa gambar (JPG, PNG, atau WebP).',
            'new_photos.*.max' => 'Ukuran setiap foto maksimal 30 MB.',
        ]);

        DB::transaction(function () use ($request, $validated, $gallery) {
            // 1. Update slug hanya jika judul berubah
            $slug = $gallery->slug;
            if ($validated['title'] !== $gallery->title) {
                $baseSlug = Str::slug($validated['title']);
                $slug = $baseSlug;
                $counter = 1;
                while (Gallery::where('slug', $slug)->where('id', '!=', $gallery->id)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }
            }

            // 2. Ganti foto sampul khusus jika ada file baru
            $coverPath = $gallery->cover_image;
            if ($request->hasFile('cover_image')) {
                if ($coverPath && str_starts_with($coverPath, 'galleries/covers/')) {
                    Storage::disk('public')->delete($coverPath);
                }

                $coverPath = $this->storeCompressedWebp(
                    $request->file('cover_image'),
                    'galleries/covers',
                    'cover-'.Str::random(10)
                );
            }

            $gallery->update([
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'cover_image' => $coverPath,
                'event_date' => $validated['event_date'] ?? $gallery->event_date,
                'is_published' => $request->boolean('is_published', false),
            ]);

            // 3. Hapus foto lama yang dicentang untuk dihapus
            if (! empty($validated['delete_photos'])) {
                $photosToDelete = $gallery->photos()
                    ->whereIn('id', $validated['delete_photos'])
                    ->get();

                foreach ($photosToDelete as $photo) {
                    Storage::disk('public')->delete($photo->image_path);

                    // Jika foto yang dihapus adalah sampul aktif, reset dulu
                    if ($gallery->cover_image === $photo->image_path) {
                        $coverPath = null;
                    }

                    $photo->delete();
                }
            }

            // 4. Update caption foto lama yang tersisa
            if (! empty($validated['existing_captions'])) {
                foreach ($validated['existing_captions'] as $photoId => $caption) {
                    $gallery->photos()
                        ->where('id', $photoId)
                        ->update(['caption' => $caption]);
                }
            }

            // 5. Tambahkan foto baru jika ada yang diunggah
            if ($request->hasFile('new_photos')) {
                $lastOrder = (int) $gallery->photos()->max('sort_order');

                foreach ($request->file('new_photos') as $index => $photoFile) {
                    $lastOrder++;
                    $path = $this->storeCompressedWebp(
                        $photoFile,
                        "galleries/{$gallery->id}",
                        'photo-'.$lastOrder.'-'.Str::random(8)
                    );

                    $gallery->photos()->create([
                        'image_path' => $path,
                        'caption' => $validated['new_captions'][$index] ?? null,
                        'sort_order' => $lastOrder,
                    ]);

                    if (is_null($coverPath)) {
                        $coverPath = $path;
                    }
                }
            }

            // Pastikan cover_image tetap terisi jika masih ada foto di folder
            if (is_null($coverPath)) {
                $firstPhoto = $gallery->photos()->orderBy('sort_order')->first();
                $gallery->update(['cover_image' => $firstPhoto?->image_path]);
            } elseif ($coverPath !== $gallery->cover_image) {
                $gallery->update(['cover_image' => $coverPath]);
            }
        });

        return redirect()
            ->route('admin.galleries.edit', $gallery)
            ->with('status', 'Perubahan album galeri dan foto berhasil disimpan.');
    }

    /**
     * Menghapus folder galeri beserta seluruh file fotonya.
     */
    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->deleteDirectory("galleries/{$gallery->id}");

        if ($gallery->cover_image && str_starts_with($gallery->cover_image, 'galleries/covers/')) {
            Storage::disk('public')->delete($gallery->cover_image);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('status', 'Folder galeri dan seluruh foto di dalamnya berhasil dihapus.');
    }

    /**
     * Helper Kompresi Gambar Otomatis (tanpa mengubah resolusi asli).
     * - < 5 MB    : target ~750 KB (< 1 MB)
     * - 5 - 10 MB : target ~850 KB (< 1 MB)
     * - 10 - 20 MB: target ~1.2 MB
     * - >= 20 MB  : target ~1.5 MB (rentang 1 - 2 MB)
     */
    private function storeCompressedWebp(UploadedFile $file, string $directory, string $baseFilename): string
    {
        $originalBytes = $file->getSize();
        $mb = $originalBytes / (1024 * 1024);

        if ($mb < 5) {
            // Ukuran < 5 MB: kompres hingga < 1 MB (target ~750 KB)
            $targetBytes = (int) (0.75 * 1024 * 1024);
            $minQuality = 45;
            $startQuality = 85;
        } elseif ($mb <= 10) {
            // Ukuran 5 - 10 MB: kompres hingga < 1 MB (target ~850 KB)
            $targetBytes = (int) (0.85 * 1024 * 1024);
            $minQuality = 40;
            $startQuality = 82;
        } elseif ($mb < 20) {
            // Ukuran 10 - 20 MB: target ~1.2 MB
            $targetBytes = (int) (1.2 * 1024 * 1024);
            $minQuality = 35;
            $startQuality = 80;
        } else {
            // Ukuran >= 20 MB: target ~1.5 MB (rentang 1 - 2 MB)
            $targetBytes = (int) (1.5 * 1024 * 1024);
            $minQuality = 35;
            $startQuality = 80;
        }

        // Intervention Image v4: usingDriver() + decode() (tanpa resize agar resolusi asli terjaga)
        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decode($file->getRealPath());

        $quality = $startQuality;
        $encodedBinary = null;

        while ($quality >= $minQuality) {
            $encoded = $image->encodeUsingFormat(Format::WEBP, quality: $quality);
            $binary = (string) $encoded;
            $encodedBinary = $binary;

            if (strlen($binary) <= $targetBytes) {
                break;
            }

            $quality -= 5;
        }

        $relativePath = trim($directory, '/').'/'.$baseFilename.'.webp';
        Storage::disk('public')->put($relativePath, $encodedBinary);

        return $relativePath;
    }
}
