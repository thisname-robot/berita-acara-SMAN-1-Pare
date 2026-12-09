<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditorArticleController extends Controller
{
    public function review(Article $article)
    {
        $user = Auth::user();
        abort_if(! in_array($user->role, ['editor', 'admin']), 403);

        $article->load(['user', 'category', 'tags']);
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $article->tags->pluck('name')->implode(', ');

        return view('pages.editor.review', compact('article', 'categories', 'tags', 'selectedTags'));
    }

    public function processReview(Request $request, Article $article)
    {
        $user = Auth::user();
        abort_if(! in_array($user->role, ['editor', 'admin']), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'new_tags' => 'nullable|array',
            'new_tags.*' => 'nullable|string|max:60',
            'decision' => 'required|in:approve,revise',
            'revision_note' => 'required_if:decision,revise|nullable|string|max:1000',
            'is_headline' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
        ], [
            'revision_note.required_if' => 'Catatan revisi wajib diisi jika naskah dikembalikan ke jurnalis.',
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

        $readMinutes = max(1, (int) ceil(str_word_count($plainText) / 200));

        if ($validated['decision'] === 'approve') {
            $isHeadline = $request->boolean('is_headline');
            $isBreaking = $request->boolean('is_breaking');

            // Jika diset sebagai Headline utama baru, nonaktifkan headline lama
            if ($isHeadline) {
                Article::where('id', '!=', $article->id)
                    ->where('is_headline', true)
                    ->update(['is_headline' => false]);
            }

            $article->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'excerpt' => $excerpt,
                'content' => $validated['content'],
                'thumbnail' => $thumbnailPath,
                'status' => 'published',
                'revision_note' => null,
                'is_headline' => $isHeadline,
                'is_breaking' => $isBreaking,
                'read_time' => $readMinutes.' menit baca',
                'published_at' => $article->published_at ?? now(),
            ]);

            $statusMessage = 'Berita "'.$article->title.'" berhasil disetujui dan diterbitkan ke portal utama.';
        } else {
            $article->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'excerpt' => $excerpt,
                'content' => $validated['content'],
                'thumbnail' => $thumbnailPath,
                'status' => 'revision_needed',
                'revision_note' => $validated['revision_note'],
                'is_headline' => false,
                'is_breaking' => false,
                'read_time' => $readMinutes.' menit baca',
            ]);

            $statusMessage = 'Naskah "'.$article->title.'" dikembalikan ke jurnalis dengan catatan revisi.';
        }

        $existingTagIds = collect($validated['tag_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->all();

        $newTagIds = collect($validated['new_tags'] ?? [])
            ->map(function ($name) {
                $cleaned = preg_replace('/\s+/', ' ', trim(ltrim((string) $name, '#')));
                if ($cleaned === '') {
                    return null;
                }

                return Tag::firstOrCreate(
                    ['slug' => Str::slug($cleaned)],
                    ['name' => $cleaned]
                )->id;
            })
            ->filter()
            ->unique()
            ->take(8)
            ->all();

        $article->tags()->sync(array_values(array_unique(array_merge($existingTagIds, $newTagIds))));

        return redirect()->route('editor.dashboard')->with('status', $statusMessage);
    }

    public function toggleFlags(Request $request, Article $article)
    {
        $user = Auth::user();
        abort_if(! in_array($user->role, ['editor', 'admin']), 403);
        abort_if($article->status !== 'published', 422, 'Hanya berita yang sudah tayang yang dapat dijadikan Headline atau Breaking.');

        if ($request->has('toggle_headline')) {
            $nextState = ! $article->is_headline;
            if ($nextState) {
                Article::where('id', '!=', $article->id)->update(['is_headline' => false]);
            }
            $article->update(['is_headline' => $nextState]);
        }

        if ($request->has('toggle_breaking')) {
            $article->update(['is_breaking' => ! $article->is_breaking]);
        }

        return back()->with('status', 'Status sorotan berita "'.$article->title.'" berhasil diperbarui.');
    }

    private function syncTags(Article $article, string $rawTags): void
    {
        $tagNames = collect(explode(',', $rawTags))
            ->map(fn ($item) => trim(ltrim($item, '#')))
            ->filter()
            ->unique()
            ->take(8);

        $tagIds = $tagNames->map(function ($name) {
            return Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            )->id;
        })->all();

        $article->tags()->sync($tagIds);
    }
}
