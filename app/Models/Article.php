<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'content',
        'thumbnail',
        'status',
        'revision_note',
        'is_headline',
        'is_breaking',
        'views_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_headline' => 'boolean',
            'is_breaking' => 'boolean',
            'views_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    // Relasi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', true);
    }

    // Query Scopes
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeHeadline(Builder $query): Builder
    {
        return $query->where('is_headline', true);
    }

    public function scopeBreaking(Builder $query): Builder
    {
        return $query->where('is_breaking', true);
    }

    // Accessor bantuan untuk ringkasan & estimasi waktu baca
    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags($this->content), 180);
    }

    public function getReadTimeAttribute(): string
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = max(1, (int) ceil($words / 200));

        return "{$minutes} Menit Baca";
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (! $this->thumbnail) {
            return 'https://placehold.co/800x500/e2e8f0/1e293b?text=SMAN+1+Pare';
        }

        return Str::startsWith($this->thumbnail, ['http://', 'https://'])
            ? $this->thumbnail
            : asset('storage/'.$this->thumbnail);
    }

    public function getFormattedContentAttribute(): string
    {
        $raw = (string) $this->content;
        if (trim($raw) === '') {
            return '';
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", trim($raw));

        // 1. Jika konten berasal dari editor WYSIWYG (memiliki tag blok HTML)
        if (preg_match('/<(p|div|ul|ol|figure|iframe|a|blockquote|h[1-6])\b/i', $normalized)) {
            $html = $this->applyTypographyClasses($normalized);

            // Tangkap masing-masing tag blok dengan pasangan penutupnya sendiri (tidak tertukar antara <figure> dan </div> di dalamnya)
            $blockPattern = '/('
                .'<figure\b[\s\S]*?<\/figure>'
                .'|<div\b[\s\S]*?<\/div>'
                .'|<p\b[\s\S]*?<\/p>'
                .'|<ul\b[\s\S]*?<\/ul>'
                .'|<ol\b[\s\S]*?<\/ol>'
                .'|<blockquote\b[\s\S]*?<\/blockquote>'
                .'|<h[1-6]\b[\s\S]*?<\/h[1-6]>'
                .'|<iframe\b[\s\S]*?<\/iframe>'
                .'|<a\b[^>]*class=["\'][^"\']*link-preview-card[^"\']*["\'][^>]*>[\s\S]*?<\/a>'
                .')/i';

            $parts = preg_split($blockPattern, $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [];

            $rendered = array_map(function (string $part): string {
                $trimmed = trim($part);
                if ($trimmed === '') {
                    return '';
                }

                if (preg_match('/^<(figure|div|p|ul|ol|blockquote|h[1-6]|iframe|a)\b/i', $trimmed)) {
                    return $trimmed;
                }

                return $this->formatPlainBlocks($trimmed);
            }, $parts);

            return implode("\n", array_filter($rendered));
        }

        // 2. Jika konten berupa teks polos dengan baris baru (meski mengandung <strong>, <em>, <u>)
        return $this->formatPlainBlocks($normalized);
    }

    protected function formatPlainBlocks(string $text): string
    {
        $blocks = preg_split('/\n\s*\n/', trim($text)) ?: [];

        $htmlBlocks = array_map(function (string $block): string {
            $trimmed = trim($block);
            if ($trimmed === '') {
                return '';
            }

            $lines = array_map(function (string $line): string {
                $escaped = e($line);
                $escaped = preg_replace('/&lt;(strong|b|em|i|u)&gt;/i', '<$1>', $escaped);
                $escaped = preg_replace('/&lt;\/(strong|b|em|i|u)&gt;/i', '</$1>', $escaped);

                return preg_replace('/&lt;br\s*\/?&gt;/i', '<br>', $escaped);
            }, explode("\n", $trimmed));

            return '<p class="mb-4 leading-relaxed">'.implode('<br>', $lines).'</p>';
        }, $blocks);

        return implode("\n", array_filter($htmlBlocks));
    }

    protected function applyTypographyClasses(string $html): string
    {
        $replacements = [
            '/<p(?![^>]*\bclass=)([^>]*)>/i' => '<p class="mb-4 leading-relaxed"$1>',
            '/<p([^>]*\bclass=["\'])([^"\']*)(["\'][^>]*)>/i' => '<p$1$2 mb-4 leading-relaxed$3>',
            '/<ul(?![^>]*\bclass=)([^>]*)>/i' => '<ul class="list-disc pl-6 my-4 space-y-1.5"$1>',
            '/<ul([^>]*\bclass=["\'])([^"\']*)(["\'][^>]*)>/i' => '<ul$1$2 list-disc pl-6 my-4 space-y-1.5$3>',
            '/<ol(?![^>]*\bclass=)([^>]*)>/i' => '<ol class="list-decimal pl-6 my-4 space-y-1.5"$1>',
            '/<ol([^>]*\bclass=["\'])([^"\']*)(["\'][^>]*)>/i' => '<ol$1$2 list-decimal pl-6 my-4 space-y-1.5$3>',
        ];

        return preg_replace(array_keys($replacements), array_values($replacements), $html) ?? $html;
    }
}
