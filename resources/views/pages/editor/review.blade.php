@extends('layouts.editor')

@section('title', 'Tinjau Naskah: ' . $article->title . ' - Meja Redaksi SMAN 1 Pare')
@section('breadcrumb', 'Tinjau & Kurasi Naskah')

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
    @php
        $selectedTagIds = old('tag_ids', $article->tags->pluck('id')->toArray());
    @endphp

    <div class="w-full min-h-screen bg-surface pb-space-xl" x-data="editorArticleReview()">
        <!-- Top Header -->
        <section class="w-full bg-surface-container-low border-b border-outline-variant/50 py-space-lg">
            <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter flex flex-col gap-space-sm">
                <nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant"
                    aria-label="Breadcrumb">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('editor.dashboard') }}">Dashboard
                        Redaksi</a>
                    <span class="material-symbols-outlined text-[16px] text-outline" aria-hidden="true">chevron_right</span>
                    <span class="text-on-surface line-clamp-1">Tinjau Naskah</span>
                </nav>

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">
                                Pemeriksaan Kelayakan &amp; Penyuntingan Redaksi
                            </span>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container-highest text-on-surface">
                                Penulis: {{ $article->user->name ?? 'Jurnalis Siswa' }}
                            </span>
                        </div>
                        <h1
                            class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight mt-1">
                            Tinjau &amp; Sunting Berita
                        </h1>
                    </div>

                    <a href="{{ route('editor.dashboard') }}"
                        class="self-start md:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant text-on-surface font-label-md text-label-md transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Antrean</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Main Form -->
        <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter pt-space-lg">
            @if ($errors->any())
                <div role="alert"
                    class="mb-space-lg rounded-xl bg-error-container border border-error/30 p-space-md text-on-error-container">
                    <p class="font-semibold text-sm">Mohon lengkapi data tinjauan berikut:</p>
                    <ul class="mt-1.5 list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('editor.articles.process', $article) }}" method="POST" enctype="multipart/form-data"
                @submit="syncContent()" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                @csrf
                @method('PUT')

                <!-- Kolom Kiri (8 Kolom): Judul, Ringkasan & Editor WYSIWYG/Pratinjau -->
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
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-4 py-3 text-sm sm:text-base font-medium text-on-surface focus:outline-none focus:border-primary">
                        </div>

                        <div>
                            <label for="excerpt"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Ringkasan / Lead Berita
                            </label>
                            <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-4 py-2.5 text-sm text-on-surface focus:outline-none focus:border-primary">{{ old('excerpt', $article->excerpt) }}</textarea>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <label class="font-label-md text-label-md text-on-surface font-semibold">
                                    Isi Naskah Berita <span class="text-error">*</span>
                                </label>

                                <div
                                    class="inline-flex rounded-lg bg-surface-container-low p-0.5 border border-outline-variant/60">
                                    <button type="button" @click="editorTab = 'write'"
                                        :class="editorTab === 'write' ?
                                            'bg-surface-container-lowest text-on-surface font-semibold shadow-2xs' :
                                            'text-on-surface-variant'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Edit Naskah
                                    </button>
                                    <button type="button" @click="syncContent(); editorTab = 'preview'"
                                        :class="editorTab === 'preview' ?
                                            'bg-surface-container-lowest text-on-surface font-semibold shadow-2xs' :
                                            'text-on-surface-variant'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Pratinjau Gambar &amp; Teks
                                    </button>
                                </div>
                            </div>

                            {{-- Toolbar Format Teks, Link/Video & Sisipkan Foto --}}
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
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]"
                                            aria-hidden="true">add_a_photo</span>
                                        <span>Sisipkan Foto</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Kanvas Editor WYSIWYG --}}
                            <div x-show="editorTab === 'write'" x-ref="editor" contenteditable="true"
                                data-placeholder="Tuliskan isi berita atau tempelkan tautan YouTube / website..."
                                @keydown.tab.prevent="handleTabKey($event)" @input="syncContent(); updateToolbarState()"
                                @keyup="updateToolbarState()" @mouseup="updateToolbarState()"
                                @focus="updateToolbarState()" @paste="handlePaste($event)"
                                class="word-editor w-full rounded-b-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 text-sm leading-relaxed text-on-surface focus:outline-none focus:border-primary">
                            </div>

                            {{-- Area Pratinjau --}}
                            <div x-show="editorTab === 'preview'" style="display: none;"
                                class="word-editor w-full min-h-[340px] rounded-xl border border-outline-variant/80 bg-surface p-5 sm:p-6 text-on-surface text-sm sm:text-[15px] space-y-4">
                                <template x-if="contentText && contentText.trim().length > 0">
                                    <div x-html="contentText" class="space-y-4"></div>
                                </template>
                                <template x-if="!contentText || contentText.trim().length === 0">
                                    <p class="text-on-surface-variant italic">Naskah belum memiliki konten teks.</p>
                                </template>
                            </div>

                            <input type="hidden" name="content" x-model="contentText">
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (4 Kolom): Metadata & Keputusan Redaksi -->
                <div class="lg:col-span-4 flex flex-col gap-space-lg">
                    <div
                        class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <h2 class="font-title-md text-title-md text-on-surface">Metadata &amp; Gambar</h2>

                        <div>
                            <label for="category_id"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Kategori <span class="text-error">*</span>
                            </label>
                            <select id="category_id" name="category_id" required
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2.5 text-sm text-on-surface focus:outline-none focus:border-primary">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id) === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <span class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">Thumbnail
                                (16:9)</span>
                            <div
                                class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container-low border border-outline-variant mb-2">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Thumbnail Berita"
                                        class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewUrl">
                                    <div
                                        class="w-full h-full flex items-center justify-center text-xs text-on-surface-variant">
                                        Tidak ada gambar thumbnail
                                    </div>
                                </template>
                            </div>
                            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                                @change="handleFileChange($event)"
                                class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-surface-container-highest file:text-on-surface cursor-pointer">
                        </div>

                        {{-- Pilih Tagar & Tambah Tagar Baru --}}
                        <div class="space-y-2 pt-2 border-t border-outline-variant/40">
                            <label for="custom_tag_input"
                                class="block font-label-md text-label-md text-on-surface font-semibold">
                                Tagar (Tags)
                            </label>

                            <div class="flex items-center gap-1.5">
                                <input type="text" id="custom_tag_input" x-model="newTagInput"
                                    @keydown.enter.prevent="addCustomTag()" @keydown.comma.prevent="addCustomTag()"
                                    placeholder="Ketik tagar baru lalu Enter..."
                                    class="flex-1 rounded-lg border border-outline-variant bg-surface-container-low px-3 py-1.5 text-xs text-on-surface focus:outline-none focus:border-primary">
                                <button type="button" @click="addCustomTag()"
                                    class="px-3 py-1.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold transition-colors cursor-pointer">
                                    Tambah
                                </button>
                            </div>

                            <template x-if="customTags.length > 0">
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="(tag, index) in customTags" :key="tag">
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-surface-container-highest text-on-surface text-xs font-medium">
                                            <span x-text="'#' + tag"></span>
                                            <button type="button" @click="removeCustomTag(index)"
                                                class="text-on-surface-variant hover:text-error font-bold leading-none cursor-pointer"
                                                aria-label="Hapus tagar">
                                                &times;
                                            </button>
                                            <input type="hidden" name="new_tags[]" :value="tag">
                                        </span>
                                    </template>
                                </div>
                            </template>

                            <div
                                class="max-h-36 overflow-y-auto space-y-1.5 p-2 rounded-lg border border-outline-variant/60 bg-surface-container-low">
                                @forelse ($tags as $tag)
                                    <label class="flex items-center gap-2 text-xs text-on-surface-variant cursor-pointer">
                                        <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}"
                                            @checked(in_array($tag->id, $selectedTagIds))
                                            class="rounded border-outline-variant text-primary focus:ring-primary">
                                        <span>#{{ $tag->name }}</span>
                                    </label>
                                @empty
                                    <p class="text-[11px] text-on-surface-variant">Belum ada tagar tersedia. Tambahkan
                                        lewat
                                        kolom di atas.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-surface-container-low border border-outline-variant/60 rounded-xl p-space-lg flex flex-col gap-space-md">
                        <h2 class="font-title-md text-title-md text-on-surface">Keputusan Redaksi</h2>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="decision = 'approve'"
                                :class="decision === 'approve' ?
                                    'bg-secondary-fixed border-secondary text-on-secondary-fixed font-semibold' :
                                    'bg-surface-container-lowest border-outline-variant text-on-surface-variant'"
                                class="py-2.5 px-3 rounded-lg border text-xs flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                                <span>Setujui Tayang</span>
                            </button>

                            <button type="button" @click="decision = 'revise'"
                                :class="decision === 'revise' ?
                                    'bg-error-container border-error text-on-error-container font-semibold' :
                                    'bg-surface-container-lowest border-outline-variant text-on-surface-variant'"
                                class="py-2.5 px-3 rounded-lg border text-xs flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]"
                                    aria-hidden="true">assignment_return</span>
                                <span>Minta Revisi</span>
                            </button>
                        </div>

                        <input type="hidden" name="decision" :value="decision">

                        <div x-show="decision === 'approve'" class="space-y-2.5 pt-1">
                            <label
                                class="flex items-start gap-2.5 p-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/60 cursor-pointer">
                                <input type="checkbox" name="is_headline" value="1" @checked(old('is_headline', $article->is_headline))
                                    class="mt-0.5 rounded border-outline-variant text-primary focus:ring-primary">
                                <div>
                                    <span class="block text-xs font-semibold text-on-surface">Jadikan Headline Utama</span>
                                    <span class="block text-[11px] text-on-surface-variant">Tampil besar di bagian atas
                                        halaman portal.</span>
                                </div>
                            </label>

                            <label
                                class="flex items-start gap-2.5 p-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/60 cursor-pointer">
                                <input type="checkbox" name="is_breaking" value="1" @checked(old('is_breaking', $article->is_breaking))
                                    class="mt-0.5 rounded border-outline-variant text-primary focus:ring-primary">
                                <div>
                                    <span class="block text-xs font-semibold text-on-surface">Tandai Kabar Penting /
                                        Breaking</span>
                                    <span class="block text-[11px] text-on-surface-variant">Muncul di panel pengumuman
                                        penting.</span>
                                </div>
                            </label>
                        </div>

                        <div x-show="decision === 'revise'" class="pt-1" style="display: none;">
                            <label for="revision_note" class="block text-xs font-semibold text-on-surface mb-1.5">
                                Catatan Revisi untuk Jurnalis <span class="text-error">*</span>
                            </label>
                            <textarea id="revision_note" name="revision_note" rows="4"
                                placeholder="Jelaskan bagian yang perlu diperbaiki (ejaan, kelengkapan fakta 5W+1H, atau kualitas foto)..."
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-error">{{ old('revision_note', $article->revision_note) }}</textarea>
                        </div>

                        <button type="submit"
                            :class="decision === 'approve' ? 'bg-primary hover:bg-primary-container text-on-primary' :
                                'bg-error hover:opacity-90 text-on-error'"
                            class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 rounded-lg font-semibold text-sm px-4 py-2.5 shadow-sm transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true"
                                x-text="decision === 'approve' ? 'publish' : 'send'"></span>
                            <span
                                x-text="decision === 'approve' ? 'Setujui & Terbitkan Berita' : 'Kembalikan ke Jurnalis'"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Sematkan Link / Video YouTube --}}
        <div x-show="linkModalOpen" style="display: none;" @keydown.escape.window="linkModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" role="dialog"
            aria-modal="true">
            <div @click.outside="linkModalOpen = false"
                class="w-full max-w-md rounded-xl bg-surface-container-lowest border border-outline-variant shadow-xl overflow-hidden">
                <div
                    class="px-5 py-3.5 border-b border-outline-variant/60 bg-surface-container-low flex items-center justify-between">
                    <h2 class="text-sm font-bold text-on-surface">Sematkan Tautan atau Video YouTube</h2>
                    <button type="button" @click="linkModalOpen = false"
                        class="text-on-surface-variant hover:text-on-surface cursor-pointer" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div x-show="linkError"
                        class="rounded-lg bg-error-container border border-error/30 px-3 py-2 text-xs text-on-error-container"
                        x-text="linkError"></div>

                    <div>
                        <label for="editor_review_embed_url" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Tempel URL (YouTube, Gambar, atau Halaman Web) <span class="text-error">*</span>
                        </label>
                        <input type="url" id="editor_review_embed_url" x-model="linkUrlInput"
                            @keydown.enter.prevent="insertLinkEmbed()"
                            placeholder="https://www.youtube.com/watch?v=... atau https://..."
                            class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                        <p class="mt-1 text-[11px] text-on-surface-variant">
                            Link YouTube otomatis menjadi pemutar video, link gambar menjadi foto, dan link web menjadi
                            kartu
                            pratinjau.
                        </p>
                    </div>

                    <div class="pt-2 border-t border-outline-variant/40 flex items-center justify-end gap-2">
                        <button type="button" @click="linkModalOpen = false"
                            class="px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-container-low cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="insertLinkEmbed()" :disabled="linkLoading"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold disabled:opacity-60 cursor-pointer">
                            <span x-text="linkLoading ? 'Memproses...' : 'Sematkan'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Sisipkan Foto Dokumentasi --}}
        <div x-show="imageModalOpen" style="display: none;" @keydown.escape.window="imageModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" role="dialog"
            aria-modal="true">
            <div @click.outside="imageModalOpen = false"
                class="w-full max-w-md rounded-xl bg-surface-container-lowest border border-outline-variant shadow-xl overflow-hidden">
                <div
                    class="px-5 py-3.5 border-b border-outline-variant/60 bg-surface-container-low flex items-center justify-between">
                    <h2 class="text-sm font-bold text-on-surface">Unggah Foto Dokumentasi (Maks. 3 Sejajar)</h2>
                    <button type="button" @click="imageModalOpen = false"
                        class="text-on-surface-variant hover:text-on-surface cursor-pointer" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div x-show="inlineError"
                        class="rounded-lg bg-error-container border border-error/30 px-3 py-2 text-xs text-on-error-container"
                        x-text="inlineError"></div>

                    <div>
                        <label for="editor_review_doc_image" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Pilih 1–3 Foto Dokumentasi <span class="text-error">*</span>
                        </label>
                        <input type="file" id="editor_review_doc_image" x-ref="inlinePhotoInput"
                            accept="image/jpeg,image/png,image/jpg,image/webp" multiple
                            class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-surface-container-highest file:text-on-surface cursor-pointer">
                        <p class="mt-1 text-[11px] text-on-surface-variant">
                            Pilih 1 foto untuk tampilan penuh, atau 2–3 foto sekaligus untuk otomatis sejajar dalam 1 baris.
                        </p>
                    </div>

                    <div>
                        <label for="editor_review_doc_caption" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Keterangan Foto / Galeri (Opsional)
                        </label>
                        <input type="text" id="editor_review_doc_caption" x-model="inlineCaption" maxlength="200"
                            placeholder="Contoh: Dokumentasi rangkaian kegiatan di lapangan sekolah"
                            class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                    </div>

                    <div class="pt-2 border-t border-outline-variant/40 flex items-center justify-end gap-2">
                        <button type="button" @click="imageModalOpen = false"
                            class="px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-container-low cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="uploadInlinePhoto()" :disabled="inlineUploading"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold disabled:opacity-60 cursor-pointer">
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
            Alpine.data('editorArticleReview', () => ({
                decision: '{{ old('decision', 'approve') }}',
                previewUrl: @js($article->thumbnail ? $article->thumbnail_url : ''),
                contentText: @js(old('content', $article->content)),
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
                newTagInput: '',
                customTags: @js(array_values(array_filter(array_map('trim', (array) old('new_tags', []))))),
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

                    const lower = cleaned.toLowerCase();
                    const alreadyAdded = this.customTags.some(
                        (tag) => String(tag).toLowerCase() === lower
                    );

                    if (!alreadyAdded) {
                        this.customTags.push(cleaned);
                    }

                    this.newTagInput = '';
                },

                removeCustomTag(index) {
                    this.customTags.splice(index, 1);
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
                    if (!editor) return;

                    const textOnly = (editor.textContent || '').trim();
                    const hasMedia = Boolean(editor.querySelector('img, figure, iframe'));
                    this.contentText = (textOnly === '' && !hasMedia) ? '' : editor.innerHTML;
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
                        const response = await fetch(@js(route('admin.articles.upload-images')), {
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

                        const safeAlt = this.escapeHtml(data.caption || 'Dokumentasi kegiatan');
                        const captionHtml = data.caption ?
                            `<figcaption class="text-xs text-center text-[#64748B] mt-2">${this.escapeHtml(data.caption)}</figcaption>` :
                            '';

                        let figureHtml = '';
                        if (urls.length === 1) {
                            figureHtml =
                                `<figure class="my-5"><img src="${this.escapeHtml(urls[0])}" alt="${safeAlt}" class="w-full rounded-lg object-cover" />${captionHtml}</figure><p><br></p>`;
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
