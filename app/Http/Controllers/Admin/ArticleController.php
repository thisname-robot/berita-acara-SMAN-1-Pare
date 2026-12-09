<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Menampilkan daftar seluruh artikel untuk dikelola redaksi.
     */
    public function index(Request $request)
    {
        $query = Article::with(['user', 'category', 'tags'])->latest();

        // Filter berdasarkan pencarian judul
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->paginate(10)->withQueryString();

        return view('pages.admin.articles.index', compact('articles'));
    }

    /**
     * Menampilkan formulir pembuatan artikel baru.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('pages.admin.articles.create', compact('categories', 'tags'));
    }

    /**
     * Menyimpan artikel baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,pending,published',
            'published_at' => 'nullable|date',
            'is_headline' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'new_tags' => 'nullable|array',
            'new_tags.*' => 'string|max:50',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('articles/thumbnails', 'public');
        }

        $publishedAt = null;
        if ($validated['status'] === 'published') {
            $publishedAt = ! empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])
                : now();
        }

        $article = Article::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::random(5),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'is_headline' => $request->has('is_headline'),
            'is_breaking' => $request->has('is_breaking'),
            'published_at' => $publishedAt,
        ]);

        $tagIds = $this->resolveTagIds($validated['tags'] ?? [], $validated['new_tags'] ?? []);
        if (! empty($tagIds)) {
            $article->tags()->sync($tagIds);
        }

        return redirect()->route('admin.articles.index')
            ->with('status', 'Artikel berita berhasil disimpan.');
    }

    /**
     * Menampilkan formulir penyuntingan artikel.
     */
    public function edit(Article $article)
    {
        $categories = Category::all();
        $tags = Tag::all();
        $selectedTags = $article->tags->pluck('id')->toArray();

        return view('pages.admin.articles.edit', compact('article', 'categories', 'tags', 'selectedTags'));
    }

    /**
     * Memperbarui artikel di database.
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,pending,revision_needed,published',
            'published_at' => 'nullable|date',
            'revision_note' => 'nullable|string',
            'is_headline' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'new_tags' => 'nullable|array',
            'new_tags.*' => 'string|max:50',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $article->thumbnail = $request->file('thumbnail')->store('articles/thumbnails', 'public');
        }

        $wasPublished = $article->status === 'published';
        $isNowPublished = $validated['status'] === 'published';

        $publishedAt = $article->published_at;
        if ($isNowPublished) {
            if (! empty($validated['published_at'])) {
                $publishedAt = Carbon::parse($validated['published_at']);
            } elseif (! $wasPublished) {
                $publishedAt = now();
            }
        } else {
            $publishedAt = null;
        }

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
            'revision_note' => $validated['status'] === 'revision_needed' ? $validated['revision_note'] : null,
            'is_headline' => $request->has('is_headline'),
            'is_breaking' => $request->has('is_breaking'),
            'published_at' => $publishedAt,
        ]);

        $tagIds = $this->resolveTagIds($validated['tags'] ?? [], $validated['new_tags'] ?? []);
        $article->tags()->sync($tagIds);

        return redirect()->route('admin.articles.index')
            ->with('status', 'Artikel berita berhasil diperbarui.');
    }

    /**
     * Menggabungkan tagar terpilih dan membuat tagar baru jika belum ada.
     */
    private function resolveTagIds(array $existingIds, array $newTags): array
    {
        $ids = collect($existingIds)->map(fn ($id) => (int) $id);

        foreach ($newTags as $rawTag) {
            $cleanName = trim(preg_replace('/\s+/', ' ', ltrim((string) $rawTag, '#')));
            if ($cleanName === '') {
                continue;
            }

            $slug = Str::slug($cleanName);
            if ($slug === '') {
                continue;
            }

            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $cleanName]
            );

            $ids->push($tag->id);
        }

        return $ids->unique()->values()->all();
    }

    /**
     * Menghapus artikel.
     */
    public function destroy(Article $article)
    {
        $disk = Storage::disk('public');

        if ($article->thumbnail && $disk->exists($article->thumbnail)) {
            $disk->delete($article->thumbnail);
        }

        $contentPaths = $this->extractArticleImagePaths($article->content);
        if (! empty($contentPaths)) {
            $disk->delete($contentPaths);
        }

        $article->tags()->detach();
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('status', 'Artikel berita berhasil dihapus.');
    }

    private function extractArticleImagePaths(?string $html): array
    {
        if (empty($html)) {
            return [];
        }

        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $html, $matches);
        $srcs = $matches[1] ?? [];

        $storageBaseUrl = rtrim(asset('storage'), '/');
        $paths = [];

        foreach ($srcs as $src) {
            $cleanSrc = html_entity_decode(trim($src), ENT_QUOTES, 'UTF-8');
            $urlPath = parse_url($cleanSrc, PHP_URL_PATH) ?? $cleanSrc;

            // Normalisasi prefix '/storage/...' atau 'storage/...'
            if (str_starts_with($urlPath, '/storage/')) {
                $relativePath = ltrim(substr($urlPath, strlen('/storage/')), '/');
            } elseif (str_starts_with($urlPath, 'storage/')) {
                $relativePath = ltrim(substr($urlPath, strlen('storage/')), '/');
            } elseif ($storageBaseUrl !== '' && str_starts_with($cleanSrc, $storageBaseUrl.'/')) {
                $relativePath = ltrim(substr($cleanSrc, strlen($storageBaseUrl.'/')), '/');
            } else {
                continue;
            }

            // Batasi hanya pada direktori foto artikel agar aman
            if (str_starts_with($relativePath, 'articles/content/') || str_starts_with($relativePath, 'articles/thumbnails/')) {
                $paths[] = $relativePath;
            }
        }

        return array_values(array_unique($paths));
    }

    public function uploadInlineImage(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'caption' => 'nullable|string|max:200',
        ], [
            'image.required' => 'Pilih file foto dokumentasi terlebih dahulu.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPEG, PNG, JPG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 3 MB.',
        ]);

        $path = $request->file('image')->store('articles/content', 'public');

        return response()->json([
            'url' => asset('storage/'.$path),
            'caption' => trim((string) ($validated['caption'] ?? '')),
        ]);
    }

    public function uploadInlineImages(Request $request)
    {
        $validated = $request->validate([
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'caption' => 'nullable|string|max:200',
        ], [
            'images.required' => 'Pilih minimal 1 foto dokumentasi.',
            'images.max' => 'Maksimal 3 foto dalam satu baris galeri sejajar.',
            'images.*.image' => 'Semua file harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPEG, PNG, JPG, atau WebP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 3 MB.',
        ]);

        $urls = [];
        foreach ($request->file('images') as $file) {
            $path = $file->store('articles/content', 'public');
            $urls[] = asset('storage/'.$path);
        }

        return response()->json([
            'urls' => $urls,
            'caption' => trim((string) ($validated['caption'] ?? '')),
        ]);
    }

    public function fetchLinkPreview(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2000'],
        ], [
            'url.required' => 'Masukkan URL terlebih dahulu.',
            'url.url' => 'Format URL tidak valid.',
        ]);

        $url = trim($validated['url']);
        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return response()->json([
                'message' => 'Hanya tautan HTTP atau HTTPS yang didukung.',
            ], 422);
        }

        // Cegah akses ke IP lokal / private network (SSRF protection)
        $ip = gethostbyname($host);
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return response()->json([
                'message' => 'Alamat URL internal tidak diizinkan.',
            ], 422);
        }

        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 6,
                    'user_agent' => 'Mozilla/5.0 (compatible; SMAN1PareBot/1.0)',
                    'follow_location' => 1,
                    'max_redirects' => 4,
                ],
                'ssl' => [
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                ],
            ]);

            $html = @file_get_contents($url, false, $context);
            if (! is_string($html) || $html === '') {
                return response()->json([
                    'title' => $host,
                    'description' => $url,
                    'image' => null,
                    'domain' => $host,
                    'url' => $url,
                ]);
            }

            $previousUseErrors = libxml_use_internal_errors(true);
            $dom = new \DOMDocument;
            $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
            libxml_clear_errors();
            libxml_use_internal_errors($previousUseErrors);

            $xpath = new \DOMXPath($dom);

            $getMeta = function (array $queries) use ($xpath): ?string {
                foreach ($queries as $q) {
                    $nodes = $xpath->query($q);
                    if ($nodes && $nodes->length > 0) {
                        $val = trim((string) $nodes->item(0)->nodeValue);
                        if ($val !== '') {
                            return $val;
                        }
                    }
                }

                return null;
            };

            $title = $getMeta([
                "//meta[@property='og:title']/@content",
                "//meta[@name='twitter:title']/@content",
                '//title',
            ]) ?? $host;

            $description = $getMeta([
                "//meta[@property='og:description']/@content",
                "//meta[@name='description']/@content",
                "//meta[@name='twitter:description']/@content",
            ]);

            $image = $getMeta([
                "//meta[@property='og:image']/@content",
                "//meta[@name='twitter:image']/@content",
            ]);

            if ($image && ! Str::startsWith($image, ['http://', 'https://'])) {
                $base = $scheme.'://'.$host.($parts['port'] ?? '' ? ':'.$parts['port'] : '');
                $image = str_starts_with($image, '/')
                    ? $base.$image
                    : $base.'/'.ltrim($image, '/');
            }

            return response()->json([
                'title' => Str::limit($title, 140),
                'description' => $description ? Str::limit($description, 180) : null,
                'image' => $image,
                'domain' => $host,
                'url' => $url,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'title' => $host,
                'description' => $url,
                'image' => null,
                'domain' => $host,
                'url' => $url,
            ]);
        }
    }
}
