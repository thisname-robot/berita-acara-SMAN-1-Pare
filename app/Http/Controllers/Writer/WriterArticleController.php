<?php

namespace App\Http\Controllers\Writer;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WriterArticleController extends Controller
{
    public function index()
    {
        return redirect()->route('writer.dashboard');
    }

    public function create()
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer', 403, 'Akses khusus untuk Jurnalis / Writer.');

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('pages.writer.articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer', 403, 'Akses khusus untuk Jurnalis / Writer.');

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'tags' => 'nullable|string|max:255',
            'action_type' => 'required|in:draft,pending',
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori berita.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'content.required' => 'Isi berita / naskah wajib ditulis.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran gambar thumbnail maksimal 3 MB.',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('articles/thumbnails', 'public');
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug ?: 'berita';
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = ($baseSlug ?: 'berita') . '-' . $counter++;
        }

        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($validated['content'])));
        $excerpt = ! empty($validated['excerpt'])
            ? $validated['excerpt']
            : Str::limit($plainText, 180);

        $wordCount = str_word_count($plainText);
        $readMinutes = max(1, (int) ceil($wordCount / 200));

        $status = $validated['action_type'] === 'pending' ? 'pending' : 'draft';

        $article = DB::transaction(function () use ($user, $validated, $slug, $excerpt, $thumbnailPath, $status, $readMinutes) {
            $article = Article::create([
                'user_id' => $user->id,
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'excerpt' => $excerpt,
                'content' => $validated['content'],
                'thumbnail' => $thumbnailPath,
                'status' => $status,
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 0,
                'read_time' => $readMinutes . ' menit baca',
                'published_at' => null,
            ]);

            $this->syncTagsFromInput($article, $validated['tags'] ?? '');

            return $article;
        });

        $message = $status === 'pending'
            ? 'Berita "' . $article->title . '" berhasil diajukan ke meja redaksi (Pending Review).'
            : 'Draf berita "' . $article->title . '" berhasil disimpan.';

        return redirect()->route('writer.dashboard')->with('status', $message);
    }

    public function edit(Article $article)
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer' || (int) $article->user_id !== (int) $user->id, 403);
        abort_if($article->status === 'published', 403, 'Berita yang sudah tayang tidak dapat disunting langsung oleh writer.');

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $article->tags->pluck('name')->implode(', ');

        return view('pages.writer.articles.edit', compact('article', 'categories', 'tags', 'selectedTags'));
    }

    public function update(Request $request, Article $article)
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer' || (int) $article->user_id !== (int) $user->id, 403);
        abort_if($article->status === 'published', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'tags' => 'nullable|string|max:255',
            'action_type' => 'required|in:draft,pending',
        ]);

        $thumbnailPath = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath && Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('articles/thumbnails', 'public');
        }

        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($validated['content'])));
        $excerpt = ! empty($validated['excerpt'])
            ? $validated['excerpt']
            : Str::limit($plainText, 180);

        $wordCount = str_word_count($plainText);
        $readMinutes = max(1, (int) ceil($wordCount / 200));

        $status = $validated['action_type'] === 'pending' ? 'pending' : 'draft';

        DB::transaction(function () use ($article, $validated, $excerpt, $thumbnailPath, $status, $readMinutes) {
            $article->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'excerpt' => $excerpt,
                'content' => $validated['content'],
                'thumbnail' => $thumbnailPath,
                'status' => $status,
                'read_time' => $readMinutes . ' menit baca',
            ]);

            $this->syncTagsFromInput($article, $validated['tags'] ?? '');
        });

        $message = $status === 'pending'
            ? 'Perubahan pada "' . $article->title . '" berhasil dikirim ulang untuk review redaksi.'
            : 'Draf "' . $article->title . '" berhasil diperbarui.';

        return redirect()->route('writer.dashboard')->with('status', $message);
    }

    public function destroy(Article $article)
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer' || (int) $article->user_id !== (int) $user->id, 403);
        abort_if($article->status !== 'draft', 403, 'Hanya naskah berstatus draf yang dapat dihapus.');

        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->tags()->detach();
        $article->delete();

        return redirect()->route('writer.dashboard')
            ->with('status', 'Draf artikel berhasil dihapus.');
    }

    private function syncTagsFromInput(Article $article, string $rawTags): void
    {
        $tagItems = collect(explode(',', $rawTags))
            ->map(function ($item) {
                $cleanName = preg_replace('/\s+/', ' ', trim(ltrim($item, '#')));
                $cleanName = Str::limit($cleanName, 50, '');
                $slug = Str::slug($cleanName);

                if ($cleanName === '' || $slug === '') {
                    return null;
                }

                return [
                    'name' => $cleanName,
                    'slug' => $slug,
                ];
            })
            ->filter()
            ->unique('slug')
            ->take(8);

        $tagIds = $tagItems->map(function ($tagData) {
            return Tag::firstOrCreate(
                ['slug' => $tagData['slug']],
                ['name' => $tagData['name']]
            )->id;
        })->all();

        $article->tags()->sync($tagIds);
    }

    public function uploadInlineImage(Request $request)
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer', 403, 'Akses khusus untuk Jurnalis / Writer.');

        $validated = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'caption' => 'nullable|string|max:200',
        ], [
            'image.required' => 'Silakan pilih file foto dokumentasi terlebih dahulu.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto dokumentasi maksimal 3 MB.',
        ]);

        $path = $request->file('image')->store('articles/content', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
            'caption' => trim((string) ($validated['caption'] ?? '')),
        ]);
    }

    public function uploadInlineImages(Request $request)
    {
        $user = Auth::user();
        abort_if($user->role !== 'writer', 403, 'Akses khusus untuk Jurnalis / Writer.');

        $validated = $request->validate([
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'caption' => 'nullable|string|max:200',
        ], [
            'images.required' => 'Pilih minimal 1 file foto dokumentasi terlebih dahulu.',
            'images.max' => 'Maksimal 3 foto dalam satu baris sejajar.',
            'images.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran setiap foto dokumentasi maksimal 3 MB.',
        ]);

        $urls = [];
        foreach ($request->file('images', []) as $file) {
            $path = $file->store('articles/content', 'public');
            $urls[] = asset('storage/' . $path);
        }

        return response()->json([
            'urls' => $urls,
            'caption' => trim((string) ($validated['caption'] ?? '')),
        ]);
    }
}
