@extends('layouts.writer')

@php
    $selectedTagNames = collect(old('tags', $article->tags->pluck('name')->toArray()))
        ->map(fn($tag) => is_string($tag) ? explode(',', $tag) : [$tag])
        ->flatten()
        ->map(fn($tag) => trim(ltrim((string) $tag, '#')))
        ->filter()
        ->unique()
        ->values()
        ->all();
@endphp

@section('title', 'Sunting Berita: ' . $article->title . ' - Ruang Jurnalis SMAN 1 Pare')
@section('breadcrumb', 'Sunting Naskah')

@push('styles')
    <style>
        .word-editor {
            min-height: 340px;
            outline: none;
        }

        .word-editor:empty::before {
            content: attr(data-placeholder);
            color: #94A3B8;
            pointer-events: none;
            display: block;
        }

        .word-editor p,
        .word-editor div:not(.embed-video-wrapper):not(.link-preview-card) {
            margin-bottom: 0.75rem;
            line-height: 1.65;
        }

        .word-editor ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin: 0.75rem 0;
        }

        .word-editor ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin: 0.75rem 0;
        }

        .word-editor li {
            margin-bottom: 0.25rem;
        }

        .word-editor figcaption {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            line-height: 1.5;
            text-align: center;
            color: #64748B;
        }

        .word-editor .embed-video-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            margin: 1rem 0;
            border-radius: 0.5rem;
            overflow: hidden;
            background: #0F172A;
        }

        .word-editor .embed-video-wrapper iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .word-editor .link-preview-card {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin: 1rem 0;
            padding: 0.875rem;
            border: 1px solid #E2E8F0;
            border-radius: 0.625rem;
            background: #F8FAFC;
            text-decoration: none;
            color: inherit;
        }

        @media (min-width: 640px) {
            .word-editor .link-preview-card {
                flex-direction: row;
                align-items: center;
            }
        }

        .word-editor .link-preview-thumb {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 0.375rem;
            background: #E2E8F0;
        }

        @media (min-width: 640px) {
            .word-editor .link-preview-thumb {
                width: 11rem;
                flex-shrink: 0;
            }
        }
    </style>
@endpush

@section('content')
    <div class="w-full min-h-screen bg-surface pb-space-xl" x-data="writerEditArticleForm()">
        <!-- Top Header -->
        <section class="w-full bg-surface-container-low border-b border-outline-variant/50 py-space-lg">
            <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter flex flex-col gap-space-sm">
                <nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant"
                    aria-label="Breadcrumb">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('writer.dashboard') }}">Dashboard
                        Jurnalis</a>
                    <span class="material-symbols-outlined text-[16px] text-outline" aria-hidden="true">chevron_right</span>
                    <span class="text-on-surface line-clamp-1">Sunting: {{ $article->title }}</span>
                </nav>

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">
                                Penyuntingan Naskah
                            </span>

                            @if ($article->status === 'pending')
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container-highest text-on-surface">
                                    Status: Pending Review
                                </span>
                            @elseif (in_array($article->status, ['revision_needed', 'rejected']))
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-error-container text-on-error-container">
                                    Status: Perlu Revisi
                                </span>
                            @else
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container text-on-surface-variant">
                                    Status: Draf
                                </span>
                            @endif
                        </div>

                        <h1
                            class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight mt-1">
                            Sunting Naskah Berita
                        </h1>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                            Terakhir diperbarui {{ $article->updated_at->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 self-start md:self-auto">
                        <a href="{{ route('writer.dashboard') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant text-on-surface font-label-md text-label-md transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Form Container -->
        <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter pt-space-lg">
            {{-- Banner Catatan Revisi dari Editor jika artikel dikembalikan --}}
            @if (in_array($article->status, ['revision_needed', 'rejected']) && !empty($article->revision_note))
                <div role="alert"
                    class="mb-space-lg rounded-xl bg-error-container border border-error/30 p-space-md text-on-error-container flex items-start gap-3">
                    <span class="material-symbols-outlined text-[22px] shrink-0 mt-0.5"
                        aria-hidden="true">rate_review</span>
                    <div>
                        <p class="font-semibold text-sm">Catatan Revisi dari Editor / Guru Pembina</p>
                        <p class="text-sm mt-1 leading-relaxed">{{ $article->revision_note }}</p>
                    </div>
                </div>
            @endif

            {{-- Error Validasi --}}
            @if ($errors->any())
                <div role="alert"
                    class="mb-space-lg rounded-xl bg-error-container border border-error/30 p-space-md text-on-error-container">
                    <p class="font-semibold text-sm">Periksa kembali isian formulir naskah:</p>
                    <ul class="mt-1.5 list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('writer.articles.update', $article) }}" method="POST" enctype="multipart/form-data"
                @submit="syncContent()" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                @csrf
                @method('PUT')

                {{-- Kolom Kiri (8 Kolom): Judul, Ringkasan, dan Isi Berita --}}
                <div class="lg:col-span-8 flex flex-col gap-space-lg">
                    <div
                        class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <div>
                            <label for="title"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Judul Berita <span class="text-error">*</span>
                            </label>
                            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}"
                                required
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-4 py-3 text-sm sm:text-base font-medium text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">
                        </div>

                        <div>
                            <label for="excerpt"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Ringkasan / Lead Singkat (Opsional)
                            </label>
                            <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
                                placeholder="Ringkasan singkat 1-2 kalimat untuk kartu berita..."
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">{{ old('excerpt', $article->excerpt) }}</textarea>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <label class="font-label-md text-label-md text-on-surface font-semibold">
                                    Isi Naskah Berita <span class="text-error">*</span>
                                </label>

                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-medium text-on-surface-variant"
                                        x-text="wordCount + ' kata'"></span>
                                    <div
                                        class="inline-flex rounded-lg bg-surface-container-low p-0.5 border border-outline-variant/60">
                                        <button type="button" @click="editorTab = 'write'"
                                            :class="editorTab === 'write' ?
                                                'bg-surface-container-lowest text-on-surface shadow-2xs font-semibold' :
                                                'text-on-surface-variant'"
                                            class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                            Tulis Naskah
                                        </button>
                                        <button type="button" @click="syncContent(); editorTab = 'preview'"
                                            :class="editorTab === 'preview' ?
                                                'bg-surface-container-lowest text-on-surface shadow-2xs font-semibold' :
                                                'text-on-surface-variant'"
                                            class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                            Pratinjau Hasil
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Toolbar Format Teks, Sematkan Link & Sisipkan Foto --}}
                            <div x-show="editorTab === 'write'"
                                class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-t-lg bg-surface-container-low border border-b-0 border-outline-variant">
                                <div class="flex flex-wrap items-center gap-1">
                                    <button type="button" @mousedown.prevent="execCmd('bold')"
                                        :class="activeStates.bold ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Huruf Tebal (Ctrl+B)" class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_bold</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('italic')"
                                        :class="activeStates.italic ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Huruf Miring (Ctrl+I)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_italic</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('underline')"
                                        :class="activeStates.underline ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Garis Bawah (Ctrl+U)" class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_underlined</span>
                                    </button>

                                    <span class="h-4 w-px bg-outline-variant mx-1" aria-hidden="true"></span>

                                    <button type="button" @mousedown.prevent="execCmd('justifyLeft')"
                                        :class="activeStates.justifyLeft ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Rata Kiri (Align Left)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_left</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('justifyCenter')"
                                        :class="activeStates.justifyCenter ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Rata Tengah (Align Center)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_center</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('justifyRight')"
                                        :class="activeStates.justifyRight ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Rata Kanan (Align Right)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_right</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('justifyFull')"
                                        :class="activeStates.justifyFull ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Rata Kiri-Kanan (Justify)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_justify</span>
                                    </button>

                                    <span class="h-4 w-px bg-outline-variant mx-1" aria-hidden="true"></span>

                                    <button type="button" @mousedown.prevent="execCmd('insertUnorderedList')"
                                        :class="activeStates.insertUnorderedList ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Daftar Bullet" class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_list_bulleted</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('insertOrderedList')"
                                        :class="activeStates.insertOrderedList ? 'bg-primary text-on-primary' :
                                            'hover:bg-surface-container-highest text-on-surface'"
                                        title="Daftar Bernomor (Numbering)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_list_numbered</span>
                                    </button>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button"
                                        @click="saveSelection(); linkError = ''; linkUrlInput = ''; linkModalOpen = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-highest text-on-surface text-xs font-semibold transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]"
                                            aria-hidden="true">smart_display</span>
                                        <span>Sematkan Link</span>
                                    </button>

                                    <button type="button"
                                        @click="saveSelection(); inlineError = ''; imageModalOpen = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-secondary-fixed hover:bg-secondary text-on-secondary-fixed text-xs font-semibold transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]"
                                            aria-hidden="true">add_a_photo</span>
                                        <span>Sisipkan Foto</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Kanvas Editor WYSIWYG --}}
                            <div x-show="editorTab === 'write'" x-ref="editor" contenteditable="true"
                                data-placeholder="Tuliskan berita secara lengkap, kronologis, dan faktual, atau tempel tautan YouTube / website..."
                                @keydown.tab.prevent="handleTabKey($event)" @input="syncContent(); updateToolbarState()"
                                @keyup="updateToolbarState()" @mouseup="updateToolbarState()"
                                @focus="updateToolbarState()" @paste="handlePaste($event)"
                                class="word-editor w-full rounded-b-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 text-sm leading-relaxed text-on-surface focus:outline-none focus:border-primary">
                            </div>

                            {{-- Area Pratinjau Visual Artikel & Foto Dokumentasi --}}
                            <div x-show="editorTab === 'preview'" x-cloak
                                class="word-editor w-full min-h-[340px] rounded-xl border border-outline-variant bg-surface-container-lowest px-5 py-4 prose max-w-none text-sm leading-relaxed text-on-surface">
                                <template x-if="contentText && contentText.trim().length > 0">
                                    <div x-html="contentText"></div>
                                </template>
                                <template x-if="!contentText || contentText.trim().length === 0">
                                    <p class="text-on-surface-variant italic">Belum ada isi naskah yang ditulis untuk
                                        dipratinjau.</p>
                                </template>
                            </div>

                            <input type="hidden" name="content" x-model="contentText">
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan (4 Kolom): Kategori, Thumbnail, Tagar, dan Aksi Simpan --}}
                <div class="lg:col-span-4 flex flex-col gap-space-lg">
                    <!-- Kategori & Tagar -->
                    <div
                        class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <h2 class="font-title-md text-title-md text-on-surface">Klasifikasi &amp; Topik</h2>

                        <div>
                            <label for="category_id"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Kategori Berita <span class="text-error">*</span>
                            </label>
                            <select id="category_id" name="category_id" required
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2.5 text-sm text-on-surface focus:outline-none focus:border-primary">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id) === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="custom_tag_input"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Tagar / Kata Kunci
                            </label>

                            <div class="flex items-center gap-1.5">
                                <input type="text" id="custom_tag_input" x-model="newTagInput"
                                    @keydown.enter.prevent="addCustomTag()" @keydown.comma.prevent="addCustomTag()"
                                    placeholder="Ketik tagar lalu Enter..."
                                    class="flex-1 rounded-lg border border-outline-variant bg-surface-container-low px-3 py-1.5 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">
                                <button type="button" @click="addCustomTag()"
                                    class="px-3 py-1.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold transition-colors cursor-pointer">
                                    Tambah
                                </button>
                            </div>

                            <input type="hidden" name="tags" :value="selectedTags.join(', ')">

                            <template x-if="selectedTags.length > 0">
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <template x-for="(tag, index) in selectedTags" :key="tag">
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-surface-container-highest text-on-surface text-xs font-medium">
                                            <span x-text="'#' + tag"></span>
                                            <button type="button" @click="removeTag(index)"
                                                class="text-on-surface-variant hover:text-error font-bold leading-none cursor-pointer"
                                                aria-label="Hapus tagar">
                                                &times;
                                            </button>
                                        </span>
                                    </template>
                                </div>
                            </template>

                            @if (isset($tags) && $tags->isNotEmpty())
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    @foreach ($tags->take(8) as $tag)
                                        <button type="button" @click="appendTag('{{ $tag->name }}')"
                                            class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-low hover:bg-surface-container-highest border border-outline-variant/50 text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer">
                                            + #{{ $tag->name }}
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Unggah / Ganti Thumbnail (Rasio 16:9) -->
                    <div
                        class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between">
                            <h2 class="font-title-md text-title-md text-on-surface">Gambar Utama (Thumbnail)</h2>
                            <span
                                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-secondary-fixed text-on-secondary-fixed">16:9</span>
                        </div>

                        <div
                            class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container-low border border-dashed border-outline-variant flex items-center justify-center relative">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Pratinjau Thumbnail" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl">
                                <div class="p-4 text-center flex flex-col items-center gap-1 text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[32px] text-secondary"
                                        aria-hidden="true">add_photo_alternate</span>
                                    <span class="text-xs font-medium">Belum ada gambar thumbnail</span>
                                    <span class="text-[11px]">JPG, PNG, atau WebP (Maks. 3 MB)</span>
                                </div>
                            </template>
                        </div>

                        <div>
                            <input type="file" id="thumbnail" name="thumbnail"
                                accept="image/jpeg,image/png,image/webp" @change="handleFileChange($event)"
                                class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-surface-container-highest file:text-on-surface hover:file:bg-primary hover:file:text-on-primary file:transition-colors cursor-pointer">
                            <p class="mt-1.5 text-[11px] text-on-surface-variant">
                                Biarkan kosong jika tetap menggunakan thumbnail yang sudah tersimpan.
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Aksi Simpan Perubahan -->
                    <div
                        class="bg-surface-container-low border border-outline-variant/60 rounded-xl p-space-lg flex flex-col gap-space-sm">
                        <p class="text-xs text-on-surface-variant">
                            Setelah perbaikan selesai, klik <strong>Kirim Ulang untuk Review</strong> agar Editor dapat
                            memeriksa naskah kembali.
                        </p>

                        <button type="submit" name="action_type" value="pending"
                            class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-semibold text-sm px-4 py-2.5 shadow-sm transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">send</span>
                            <span>Kirim Ulang untuk Review</span>
                        </button>

                        <button type="submit" name="action_type" value="draft"
                            class="min-h-[42px] w-full inline-flex items-center justify-center gap-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant text-on-surface font-semibold text-sm px-4 py-2.5 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[19px] text-secondary"
                                aria-hidden="true">save</span>
                            <span>Simpan Perubahan Draf</span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Zona Hapus Draf (Hanya muncul jika status masih draft) --}}
            @if ($article->status === 'draft')
                <div class="mt-space-lg max-w-7xl flex justify-end">
                    <form action="{{ route('writer.articles.destroy', $article) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus draf berita ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-error hover:bg-error-container/60 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                            <span>Hapus Draf Artikel Ini</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Modal Sematkan Link / Video YouTube --}}
        <div x-show="linkModalOpen" x-cloak @keydown.escape.window="linkModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/50 backdrop-blur-[2px]"
            role="dialog" aria-modal="true" aria-labelledby="modal-writer-edit-link-title">
            <div @click.outside="linkModalOpen = false"
                class="w-full max-w-md rounded-2xl bg-surface-container-lowest border border-outline-variant shadow-xl overflow-hidden">
                <div
                    class="px-5 py-4 border-b border-outline-variant/60 bg-surface-container-low flex items-center justify-between">
                    <h2 id="modal-writer-edit-link-title"
                        class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-secondary"
                            aria-hidden="true">smart_display</span>
                        <span>Sematkan Tautan atau Video YouTube</span>
                    </h2>
                    <button type="button" @click="linkModalOpen = false"
                        class="min-w-[34px] min-h-[34px] rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-highest cursor-pointer"
                        aria-label="Tutup modal">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div x-show="linkError"
                        class="rounded-lg bg-error-container border border-error/30 px-3.5 py-2.5 text-xs text-on-error-container"
                        x-text="linkError"></div>

                    <div>
                        <label for="writer_edit_embed_url" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Tempel URL (YouTube, Gambar, atau Halaman Web) <span class="text-error">*</span>
                        </label>
                        <input type="url" id="writer_edit_embed_url" x-model="linkUrlInput"
                            @keydown.enter.prevent="insertLinkEmbed()"
                            placeholder="https://www.youtube.com/watch?v=... atau https://..."
                            class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2.5 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">
                        <p class="mt-1 text-[11px] text-on-surface-variant">
                            Link YouTube otomatis menjadi pemutar video, link gambar menjadi foto, dan link web menjadi
                            kartu
                            pratinjau.
                        </p>
                    </div>

                    <div class="pt-3 border-t border-outline-variant/50 flex items-center justify-end gap-2">
                        <button type="button" @click="linkModalOpen = false"
                            class="px-4 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-xs font-semibold text-on-surface hover:bg-surface-container-highest cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="insertLinkEmbed()" :disabled="linkLoading"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold transition-colors disabled:opacity-60 cursor-pointer">
                            <span x-text="linkLoading ? 'Memproses...' : 'Sematkan'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Upload Foto Dokumentasi Kegiatan (1-3 Sejajar) -->
        <div x-show="imageModalOpen" x-cloak @keydown.escape.window="imageModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/50 backdrop-blur-[2px]"
            role="dialog" aria-modal="true" aria-labelledby="modal-inline-photo-title">

            <div @click.outside="imageModalOpen = false"
                class="w-full max-w-md rounded-2xl bg-surface-container-lowest border border-outline-variant shadow-xl overflow-hidden">
                <div
                    class="px-5 py-4 border-b border-outline-variant/60 bg-surface-container-low flex items-center justify-between">
                    <h2 id="modal-inline-photo-title"
                        class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-secondary"
                            aria-hidden="true">photo_library</span>
                        <span>Unggah Foto Dokumentasi (Maks. 3 Sejajar)</span>
                    </h2>
                    <button type="button" @click="imageModalOpen = false"
                        class="min-w-[34px] min-h-[34px] rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-highest cursor-pointer"
                        aria-label="Tutup modal">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div x-show="inlineError"
                        class="rounded-lg bg-error-container border border-error/30 px-3.5 py-2.5 text-xs text-on-error-container"
                        x-text="inlineError"></div>

                    <div>
                        <label for="inline_photo_file" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Pilih 1–3 Foto Kegiatan <span class="text-error">*</span>
                        </label>
                        <input type="file" id="inline_photo_file" x-ref="inlinePhotoInput"
                            accept="image/jpeg,image/png,image/webp" multiple
                            class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-secondary-fixed file:text-on-secondary-fixed hover:file:bg-secondary file:transition-colors cursor-pointer">
                        <p class="mt-1 text-[11px] text-on-surface-variant">
                            Pilih 1 foto untuk tampilan penuh, atau 2–3 foto sekaligus untuk otomatis sejajar dalam 1 baris.
                        </p>
                    </div>

                    <div>
                        <label for="inline_photo_caption" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Keterangan Foto / Caption (Opsional)
                        </label>
                        <input type="text" id="inline_photo_caption" x-model="inlineCaption" maxlength="200"
                            placeholder="Contoh: Suasana penyerahan piala juara oleh Kepala SMAN 1 Pare"
                            class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2.5 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">
                    </div>

                    <div class="pt-3 border-t border-outline-variant/50 flex items-center justify-end gap-2">
                        <button type="button" @click="imageModalOpen = false"
                            class="px-4 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-xs font-semibold text-on-surface hover:bg-surface-container-highest cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="uploadInlinePhoto()" :disabled="inlineUploading"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold transition-colors disabled:opacity-60 cursor-pointer">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">upload</span>
                            <span x-text="inlineUploading ? 'Mengunggah...' : 'Unggah & Sisipkan'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('writerEditArticleForm', () => ({
                previewUrl: @js($article->thumbnail ? $article->thumbnail_url : ''),
                contentText: @js(old('content', $article->content)),
                wordCount: 0,
                newTagInput: '',
                selectedTags: @js($selectedTagNames),
                editorTab: 'write',
                imageModalOpen: false,
                inlineCaption: '',
                inlineUploading: false,
                inlineError: '',
                linkModalOpen: false,
                linkUrlInput: '',
                linkLoading: false,
                linkError: '',
                savedRange: null,
                activeStates: {
                    bold: false,
                    italic: false,
                    underline: false,
                    justifyLeft: false,
                    justifyCenter: false,
                    justifyRight: false,
                    justifyFull: false,
                    insertUnorderedList: false,
                    insertOrderedList: false,
                },

                init() {
                    try {
                        document.execCommand('defaultParagraphSeparator', false, 'p');
                    } catch (e) {}

                    this.$nextTick(() => {
                        const editor = this.$refs.editor;
                        if (!editor) return;

                        if (this.contentText) {
                            editor.innerHTML = this.normalizeInitialHtml(this.contentText);
                        }
                        this.syncContent();
                    });
                },

                calculateWordCount() {
                    const editor = this.$refs.editor;
                    const rawText = editor ?
                        (editor.innerText || editor.textContent || '') :
                        String(this.contentText || '').replace(/<[^>]*>/g, ' ');

                    const cleaned = rawText.trim();
                    this.wordCount = cleaned ? cleaned.split(/\s+/).filter(Boolean).length : 0;
                },

                appendTag(tagName) {
                    const clean = String(tagName || '')
                        .replace(/^#+/, '')
                        .trim()
                        .replace(/\s+/g, ' ');
                    if (!clean) return;

                    const lower = clean.toLowerCase();
                    if (!this.selectedTags.some((t) => String(t).toLowerCase() === lower)) {
                        this.selectedTags.push(clean);
                    }
                },

                addCustomTag() {
                    const cleaned = String(this.newTagInput || '')
                        .replace(/^#+/, '')
                        .replace(/,+$/, '')
                        .trim()
                        .replace(/\s+/g, ' ');

                    if (!cleaned) {
                        this.newTagInput = '';
                        return;
                    }

                    this.appendTag(cleaned);
                    this.newTagInput = '';
                },

                removeTag(index) {
                    this.selectedTags.splice(index, 1);
                },

                normalizeInitialHtml(raw) {
                    const text = String(raw || '').trim();
                    if (!text) return '';

                    if (/<(p|div|ul|ol|figure|iframe|a|blockquote|h[1-6])\b/i.test(text)) {
                        return text;
                    }

                    return text
                        .replace(/\r\n/g, '\n')
                        .split(/\n\s*\n/)
                        .map((block) => block.trim())
                        .filter(Boolean)
                        .map((block) => `<p>${block.replace(/\n/g, '<br>')}</p>`)
                        .join('');
                },

                handleFileChange(event) {
                    const file = event.target.files?.[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previewUrl = e.target?.result || '';
                    };
                    reader.readAsDataURL(file);
                },

                handleTabKey(event) {
                    const editor = this.$refs.editor;
                    if (!editor) return;

                    editor.focus();
                    document.execCommand(event.shiftKey ? 'outdent' : 'indent', false, null);
                    this.syncContent();
                    this.updateToolbarState();
                },

                execCmd(command, value = null) {
                    const editor = this.$refs.editor;
                    if (!editor) return;

                    editor.focus();
                    document.execCommand(command, false, value);
                    this.syncContent();
                    this.updateToolbarState();
                },

                updateToolbarState() {
                    const editor = this.$refs.editor;
                    const sel = window.getSelection();
                    const insideEditor = Boolean(
                        editor &&
                        sel &&
                        sel.rangeCount > 0 &&
                        editor.contains(sel.getRangeAt(0).commonAncestorContainer)
                    );

                    Object.keys(this.activeStates).forEach((cmd) => {
                        if (!insideEditor) {
                            this.activeStates[cmd] = false;
                            return;
                        }
                        try {
                            this.activeStates[cmd] = Boolean(document.queryCommandState(cmd));
                        } catch (e) {
                            this.activeStates[cmd] = false;
                        }
                    });
                },

                syncContent() {
                    const editor = this.$refs.editor;
                    if (!editor) {
                        this.calculateWordCount();
                        return;
                    }

                    const textOnly = (editor.textContent || '').trim();
                    const hasMedia = Boolean(editor.querySelector('img, figure, iframe'));
                    this.contentText = (textOnly === '' && !hasMedia) ? '' : editor.innerHTML;
                    this.calculateWordCount();
                },

                extractYouTubeId(url) {
                    try {
                        const parsed = new URL(url);
                        const host = parsed.hostname.replace(/^www\./, '').toLowerCase();

                        if (host === 'youtu.be') {
                            const id = parsed.pathname.split('/').filter(Boolean)[0];
                            return id || null;
                        }

                        if (
                            host === 'youtube.com' ||
                            host === 'm.youtube.com' ||
                            host === 'music.youtube.com'
                        ) {
                            if (parsed.pathname === '/watch') {
                                return parsed.searchParams.get('v');
                            }
                            const parts = parsed.pathname.split('/').filter(Boolean);
                            if (parts.length >= 2 && ['embed', 'shorts', 'live', 'v'].includes(parts[
                                0])) {
                                return parts[1];
                            }
                        }
                    } catch (e) {
                        return null;
                    }

                    return null;
                },

                isDirectImageUrl(url) {
                    try {
                        const parsed = new URL(url);
                        return /\.(jpe?g|png|webp|gif)(\?.*)?$/i.test(parsed.pathname);
                    } catch (e) {
                        return false;
                    }
                },

                getCsrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                        @js(csrf_token());
                },

                async buildEmbedHtmlFromUrl(rawUrl) {
                    const trimmed = String(rawUrl || '').trim();
                    if (!/^https?:\/\//i.test(trimmed)) {
                        return null;
                    }

                    const ytId = this.extractYouTubeId(trimmed);
                    if (ytId) {
                        const safeId = encodeURIComponent(ytId);
                        return `<div class="embed-video-wrapper"><iframe src="https://www.youtube.com/embed/${safeId}" title="Video YouTube" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div><p><br></p>`;
                    }

                    if (this.isDirectImageUrl(trimmed)) {
                        const safeUrl = this.escapeHtml(trimmed);
                        return `<figure class="my-5"><img src="${safeUrl}" alt="Gambar tautan" class="w-full rounded-lg object-cover" /></figure><p><br></p>`;
                    }

                    try {
                        const response = await fetch(@js(route('admin.articles.link-preview')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                url: trimmed
                            }),
                        });

                        const data = await response.json();
                        const safeHref = this.escapeHtml(data.url || trimmed);
                        const safeTitle = this.escapeHtml(data.title || data.domain || trimmed);
                        const safeDomain = this.escapeHtml(data.domain || '');
                        const safeDesc = data.description ?
                            `<p class="text-xs text-[#64748B] line-clamp-2 mt-1">${this.escapeHtml(data.description)}</p>` :
                            '';
                        const thumbHtml = data.image ?
                            `<img src="${this.escapeHtml(data.image)}" alt="${safeTitle}" class="link-preview-thumb" />` :
                            '';

                        return `<a href="${safeHref}" target="_blank" rel="noopener noreferrer" class="link-preview-card">${thumbHtml}<div class="min-w-0 flex-1"><p class="text-[11px] font-semibold uppercase tracking-wide text-[#64748B]">${safeDomain}</p><p class="text-sm font-bold text-[#0F172A] truncate mt-0.5">${safeTitle}</p>${safeDesc}</div></a><p><br></p>`;
                    } catch (e) {
                        const safeHref = this.escapeHtml(trimmed);
                        return `<a href="${safeHref}" target="_blank" rel="noopener noreferrer" class="text-[#0369A1] underline">${safeHref}</a>`;
                    }
                },

                async insertLinkEmbed() {
                    const url = String(this.linkUrlInput || '').trim();
                    if (!url) {
                        this.linkError = 'Masukkan URL terlebih dahulu.';
                        return;
                    }

                    this.linkLoading = true;
                    this.linkError = '';

                    try {
                        const html = await this.buildEmbedHtmlFromUrl(url);
                        if (!html) {
                            this.linkError = 'URL harus diawali http:// atau https://.';
                            return;
                        }

                        this.insertHtmlAtCursor(html);
                        this.linkUrlInput = '';
                        this.linkModalOpen = false;
                    } finally {
                        this.linkLoading = false;
                    }
                },

                async handlePaste(event) {
                    event.preventDefault();
                    this.saveSelection();

                    const text = (
                        (event.clipboardData || window.clipboardData)?.getData('text/plain') ||
                        ''
                    ).trim();

                    if (!text) return;

                    if (/^https?:\/\/\S+$/i.test(text)) {
                        const embedHtml = await this.buildEmbedHtmlFromUrl(text);
                        if (embedHtml) {
                            this.insertHtmlAtCursor(embedHtml);
                            return;
                        }
                    }

                    this.restoreSelection();
                    const lines = text.replace(/\r\n/g, '\n').split('\n');
                    lines.forEach((line, idx) => {
                        if (idx > 0) {
                            document.execCommand('insertParagraph', false, null);
                        }
                        if (line.trim() !== '') {
                            document.execCommand('insertText', false, line);
                        }
                    });
                    this.syncContent();
                    this.updateToolbarState();
                },

                saveSelection() {
                    const editor = this.$refs.editor;
                    const sel = window.getSelection();
                    if (
                        editor &&
                        sel &&
                        sel.rangeCount > 0 &&
                        editor.contains(sel.getRangeAt(0).commonAncestorContainer)
                    ) {
                        this.savedRange = sel.getRangeAt(0).cloneRange();
                    }
                },

                restoreSelection() {
                    const editor = this.$refs.editor;
                    if (!editor) return;

                    editor.focus();
                    const sel = window.getSelection();
                    if (!sel) return;

                    if (this.savedRange) {
                        sel.removeAllRanges();
                        sel.addRange(this.savedRange);
                        return;
                    }

                    const range = document.createRange();
                    range.selectNodeContents(editor);
                    range.collapse(false);
                    sel.removeAllRanges();
                    sel.addRange(range);
                },

                insertHtmlAtCursor(html) {
                    const editor = this.$refs.editor;
                    if (!editor) return;

                    this.restoreSelection();

                    try {
                        document.execCommand('insertHTML', false, html);
                    } catch (e) {
                        editor.insertAdjacentHTML('beforeend', html);
                    }

                    this.savedRange = null;
                    this.syncContent();
                    this.updateToolbarState();
                },

                escapeHtml(text) {
                    const div = document.createElement('div');
                    div.textContent = String(text ?? '');
                    return div.innerHTML;
                },

                async uploadInlinePhoto() {
                    const fileInput = this.$refs.inlinePhotoInput;
                    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                        this.inlineError = 'Pilih minimal 1 file foto dokumentasi terlebih dahulu.';
                        return;
                    }

                    if (fileInput.files.length > 3) {
                        this.inlineError = 'Maksimal 3 foto dalam satu baris sejajar.';
                        return;
                    }

                    this.inlineUploading = true;
                    this.inlineError = '';

                    const formData = new FormData();
                    Array.from(fileInput.files).forEach((file) => {
                        formData.append('images[]', file);
                    });
                    formData.append('caption', this.inlineCaption || '');

                    try {
                        const response = await fetch(@js(route('writer.articles.upload-images')), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json',
                            },
                            body: formData,
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.inlineError =
                                data.message ||
                                (Array.isArray(data.errors?.images) ? data.errors.images[0] :
                                null) ||
                                'Gagal mengunggah foto.';
                            return;
                        }

                        const urls = Array.isArray(data.urls) ? data.urls : [];
                        if (urls.length === 0) {
                            this.inlineError = 'URL foto tidak ditemukan dari server.';
                            return;
                        }

                        const safeAlt = this.escapeHtml(data.caption ||
                            'Dokumentasi kegiatan SMAN 1 Pare');
                        const captionHtml = data.caption ?
                            `<figcaption class="text-xs text-center text-[#64748B] mt-2">${this.escapeHtml(data.caption)}</figcaption>` :
                            '';

                        let figureHtml = '';
                        if (urls.length === 1) {
                            figureHtml =
                                `<figure class="my-5"><img src="${this.escapeHtml(urls[0])}" alt="${safeAlt}" class="w-full rounded-xl object-cover" />${captionHtml}</figure><p><br></p>`;
                        } else {
                            const gridCols = urls.length === 2 ? 'sm:grid-cols-2' :
                            'sm:grid-cols-3';
                            const imgItems = urls
                                .map(
                                    (url, idx) =>
                                    `<img src="${this.escapeHtml(url)}" alt="${safeAlt} (${idx + 1})" class="w-full aspect-[4/3] rounded-lg object-cover" />`
                                )
                                .join('');

                            figureHtml =
                                `<figure class="my-5"><div class="grid grid-cols-1 ${gridCols} gap-3">${imgItems}</div>${captionHtml}</figure><p><br></p>`;
                        }

                        this.insertHtmlAtCursor(figureHtml);

                        fileInput.value = '';
                        this.inlineCaption = '';
                        this.imageModalOpen = false;
                    } catch (error) {
                        this.inlineError = 'Terjadi gangguan koneksi saat mengunggah foto.';
                    } finally {
                        this.inlineUploading = false;
                    }
                },
            }));
        });
    </script>
@endpush
