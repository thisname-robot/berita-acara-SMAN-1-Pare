@extends('layouts.admin')

@section('title', 'Rubah Berita: ' . $article->title . ' — Portal Redaksi')
@section('breadcrumb', 'Rubah Berita')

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
        .word-editor div {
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
        $selectedTagIds = old('tags', $article->tags->pluck('id')->toArray());
    @endphp

    <div x-data="adminArticleEdit()">
        <div class="pb-6 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-[#E0F2FE] text-[#0369A1]">
                        Kurasi &amp; Penyuntingan Admin
                    </span>
                    <span class="text-xs text-[#64748B]">
                        Penulis: <strong class="text-[#0F172A]">{{ $article->user->name ?? 'Redaksi' }}</strong>
                    </span>
                </div>
                <h1 class="font-display text-2xl font-bold text-[#0F172A] mt-1">Rubah Berita / Artikel</h1>
                <p class="text-xs text-[#64748B] mt-1">Sunting naskah dan foto dokumentasi, atur status publikasi, serta
                    kelola sorotan berita.</p>
            </div>

            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.articles.index') }}"
                class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-semibold text-[#0F172A] transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali</span>
            </a>
        </div>

        @if ($errors->any())
            <div role="alert"
                class="mt-6 rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-sm text-[#93000A]">
                <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data"
            @submit="syncContent()" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Kolom Utama Konten (8 Kolom) --}}
                <div class="lg:col-span-8 space-y-6">
                    <div class="bg-white rounded-lg border border-[#E2E8F0] p-6 shadow-sm space-y-5">
                        <div>
                            <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Judul Berita <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}"
                                required placeholder="Contoh: SMAN 1 Pare Raih Juara Umum LKS 2026"
                                class="w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2.5 text-sm font-medium text-[#0F172A] focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <label class="block text-xs font-semibold text-[#0F172A]">
                                    Isi Berita / Naskah <span class="text-[#BA1A1A]">*</span>
                                </label>

                                <div class="inline-flex rounded-lg bg-[#F1F5F9] p-0.5 border border-[#E2E8F0]">
                                    <button type="button" @click="editorTab = 'write'"
                                        :class="editorTab === 'write' ? 'bg-white text-[#0F172A] font-semibold shadow-2xs' :
                                            'text-[#64748B]'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Edit Naskah
                                    </button>
                                    <button type="button" @click="syncContent(); editorTab = 'preview'"
                                        :class="editorTab === 'preview' ? 'bg-white text-[#0F172A] font-semibold shadow-2xs' :
                                            'text-[#64748B]'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Pratinjau Gambar &amp; Teks
                                    </button>
                                </div>
                            </div>

                            {{-- Toolbar Format Teks, Link/Video & Sisipkan Foto --}}
                            <div x-show="editorTab === 'write'"
                                class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-t-lg bg-[#F8FAFC] border border-b-0 border-[#CBD5E1]">
                                <div class="flex flex-wrap items-center gap-1">
                                    {{-- Tebal, Miring, Garis Bawah --}}
                                    <button type="button" @mousedown.prevent="execCmd('bold')"
                                        :class="activeStates.bold ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Huruf Tebal (Ctrl+B)" class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_bold</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('italic')"
                                        :class="activeStates.italic ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Huruf Miring (Ctrl+I)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_italic</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('underline')"
                                        :class="activeStates.underline ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Garis Bawah (Ctrl+U)" class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_underlined</span>
                                    </button>

                                    <span class="h-4 w-px bg-[#CBD5E1] mx-1" aria-hidden="true"></span>

                                    {{-- Align Left, Center, Right, Justify --}}
                                    <button type="button" @mousedown.prevent="execCmd('justifyLeft')"
                                        :class="activeStates.justifyLeft ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Rata Kiri (Align Left)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_left</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('justifyCenter')"
                                        :class="activeStates.justifyCenter ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Rata Tengah (Align Center)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_center</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('justifyRight')"
                                        :class="activeStates.justifyRight ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Rata Kanan (Align Right)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_right</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('justifyFull')"
                                        :class="activeStates.justifyFull ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Rata Kiri-Kanan (Justify)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_align_justify</span>
                                    </button>

                                    <span class="h-4 w-px bg-[#CBD5E1] mx-1" aria-hidden="true"></span>

                                    {{-- Bullets & Numbering --}}
                                    <button type="button" @mousedown.prevent="execCmd('insertUnorderedList')"
                                        :class="activeStates.insertUnorderedList ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Daftar Bullet" class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_list_bulleted</span>
                                    </button>
                                    <button type="button" @mousedown.prevent="execCmd('insertOrderedList')"
                                        :class="activeStates.insertOrderedList ? 'bg-[#0F172A] text-white' :
                                            'hover:bg-[#E2E8F0] text-[#0F172A]'"
                                        title="Daftar Bernomor (Numbering)"
                                        class="p-1.5 rounded transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[18px]"
                                            aria-hidden="true">format_list_numbered</span>
                                    </button>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button"
                                        @click="saveSelection(); linkError = ''; linkUrlInput = ''; linkModalOpen = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-[#0F172A] text-xs font-semibold transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]"
                                            aria-hidden="true">smart_display</span>
                                        <span>Sematkan Link</span>
                                    </button>

                                    <button type="button"
                                        @click="saveSelection(); inlineError = ''; imageModalOpen = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-semibold transition-colors cursor-pointer">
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
                                class="word-editor w-full rounded-b-lg border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">
                            </div>

                            {{-- Area Pratinjau --}}
                            <div x-show="editorTab === 'preview'" style="display: none;"
                                class="word-editor w-full rounded-lg border border-[#CBD5E1] bg-[#F8FAFC] p-5 text-sm text-[#0F172A]">
                                <template x-if="contentHtml && contentHtml.trim().length > 0">
                                    <div x-html="contentHtml"></div>
                                </template>
                                <template x-if="!contentHtml || contentHtml.trim().length === 0">
                                    <p class="text-[#64748B] italic">Belum ada isi naskah untuk dipratinjau.</p>
                                </template>
                            </div>

                            <input type="hidden" name="content" x-model="contentHtml">
                        </div>
                    </div>
                </div>

                {{-- Kolom Samping Pengaturan & Publikasi (4 Kolom) --}}
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-lg border border-[#E2E8F0] p-6 shadow-sm space-y-4">
                        <h2 class="font-display text-sm font-semibold text-[#0F172A] pb-2 border-b border-[#F1F5F9]">
                            Pengaturan Publikasi
                        </h2>

                        <div>
                            <label for="status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Status Naskah <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <select id="status" name="status" x-model="statusValue"
                                class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] focus:border-[#0F172A]">
                                <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>
                                    Simpan sebagai Draft
                                </option>
                                <option value="pending"
                                    {{ old('status', $article->status) === 'pending' ? 'selected' : '' }}>
                                    Kirim untuk Review (Pending)
                                </option>
                                <option value="revision_needed"
                                    {{ old('status', $article->status) === 'revision_needed' ? 'selected' : '' }}>
                                    Kembalikan Revisi (Revision Needed)
                                </option>
                                @if (auth()->user()->role === 'admin' || auth()->user()->role === 'editor')
                                    <option value="published"
                                        {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>
                                        Langsung Terbit (Published)
                                    </option>
                                @endif
                            </select>
                        </div>

                        <div x-show="statusValue === 'revision_needed'" style="display: none;">
                            <label for="revision_note" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Catatan Revisi
                            </label>
                            <textarea id="revision_note" name="revision_note" rows="3" placeholder="Tuliskan catatan perbaikan naskah..."
                                class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-xs text-[#0F172A] focus:border-[#0F172A]">{{ old('revision_note', $article->revision_note) }}</textarea>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label for="published_at" class="block text-xs font-semibold text-[#0F172A]">
                                    Tanggal &amp; Waktu Publish
                                </label>
                                <button type="button" @click="setNow()"
                                    class="text-[11px] font-semibold text-[#0F172A] underline hover:text-[#475569] cursor-pointer">
                                    Gunakan Waktu Saat Ini
                                </button>
                            </div>
                            <input type="datetime-local" id="published_at" name="published_at" x-model="publishedAt"
                                class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">
                        </div>

                        <div>
                            <label for="category_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Kategori Rubrik <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <select id="category_id" name="category_id" required
                                class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] focus:border-[#0F172A]">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <span class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Gambar Utama (Thumbnail 16:9)
                            </span>
                            <div
                                class="aspect-video w-full rounded-lg overflow-hidden bg-[#F1F5F9] border border-[#E2E8F0] mb-2.5 flex items-center justify-center">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Thumbnail Berita"
                                        class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewUrl">
                                    <span class="text-xs text-[#64748B]">Belum ada thumbnail</span>
                                </template>
                            </div>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                                @change="handleFileChange($event)"
                                class="w-full text-xs text-[#64748B] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0F172A] file:text-white hover:file:bg-[#1E293B]">
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#F1F5F9]">
                            <label class="flex items-center gap-2.5 text-xs font-medium text-[#0F172A] cursor-pointer">
                                <input type="checkbox" name="is_headline" value="1"
                                    {{ old('is_headline', $article->is_headline) ? 'checked' : '' }}
                                    class="rounded border-[#CBD5E1] text-[#0F172A] focus:ring-[#0F172A]">
                                <span>Sematkan sebagai Berita Utama (Headline)</span>
                            </label>
                            <label class="flex items-center gap-2.5 text-xs font-medium text-[#0F172A] cursor-pointer">
                                <input type="checkbox" name="is_breaking" value="1"
                                    {{ old('is_breaking', $article->is_breaking) ? 'checked' : '' }}
                                    class="rounded border-[#CBD5E1] text-[#0F172A] focus:ring-[#0F172A]">
                                <span>Tampilkan di Ticker Breaking News</span>
                            </label>
                        </div>

                        {{-- Pilih Tagar & Tambah Tagar Baru --}}
                        <div class="space-y-2 pt-2 border-t border-[#F1F5F9]">
                            <label for="custom_tag_input" class="block text-xs font-semibold text-[#0F172A]">
                                Tagar (Tags)
                            </label>

                            <div class="flex items-center gap-1.5">
                                <input type="text" id="custom_tag_input" x-model="newTagInput"
                                    @keydown.enter.prevent="addCustomTag()" @keydown.comma.prevent="addCustomTag()"
                                    placeholder="Ketik tagar baru lalu Enter..."
                                    class="flex-1 rounded-lg border border-[#CBD5E1] px-3 py-1.5 text-xs text-[#0F172A] focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">
                                <button type="button" @click="addCustomTag()"
                                    class="px-3 py-1.5 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-semibold transition-colors cursor-pointer">
                                    Tambah
                                </button>
                            </div>

                            <template x-if="customTags.length > 0">
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="(tag, index) in customTags" :key="tag">
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#E2E8F0] text-[#0F172A] text-xs font-medium">
                                            <span x-text="'#' + tag"></span>
                                            <button type="button" @click="removeCustomTag(index)"
                                                class="text-[#64748B] hover:text-[#BA1A1A] font-bold leading-none cursor-pointer"
                                                aria-label="Hapus tagar">
                                                &times;
                                            </button>
                                            <input type="hidden" name="new_tags[]" :value="tag">
                                        </span>
                                    </template>
                                </div>
                            </template>

                            <div
                                class="max-h-36 overflow-y-auto space-y-1.5 p-2 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
                                @forelse ($tags as $tag)
                                    <label class="flex items-center gap-2 text-xs text-[#475569] cursor-pointer">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                            {{ in_array($tag->id, $selectedTagIds) ? 'checked' : '' }}
                                            class="rounded border-[#CBD5E1] text-[#0F172A]">
                                        <span>#{{ $tag->name }}</span>
                                    </label>
                                @empty
                                    <p class="text-[11px] text-[#64748B]">Belum ada tagar tersedia. Tambahkan lewat kolom
                                        di atas.</p>
                                @endforelse
                            </div>
                        </div>

                        <button type="submit"
                            class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] transition-colors cursor-pointer">
                            Simpan Perubahan Artikel
                        </button>
                    </div>
                </div>
            </div>
        </form>

        {{-- Modal Sematkan Link / Video YouTube --}}
        <div x-show="linkModalOpen" style="display: none;" @keydown.escape.window="linkModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" role="dialog"
            aria-modal="true">
            <div @click.outside="linkModalOpen = false"
                class="w-full max-w-md rounded-xl bg-white border border-[#E2E8F0] shadow-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#0F172A]">Sematkan Tautan atau Video YouTube</h2>
                    <button type="button" @click="linkModalOpen = false"
                        class="text-[#64748B] hover:text-[#0F172A] cursor-pointer" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div x-show="linkError"
                        class="rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-3 py-2 text-xs text-[#93000A]"
                        x-text="linkError"></div>

                    <div>
                        <label for="admin_edit_embed_url" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                            Tempel URL (YouTube, Gambar, atau Halaman Web) <span class="text-[#BA1A1A]">*</span>
                        </label>
                        <input type="url" id="admin_edit_embed_url" x-model="linkUrlInput"
                            @keydown.enter.prevent="insertLinkEmbed()"
                            placeholder="https://www.youtube.com/watch?v=... atau https://..."
                            class="w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2 text-xs text-[#0F172A] focus:border-[#0F172A]">
                        <p class="mt-1 text-[11px] text-[#64748B]">
                            Link YouTube otomatis menjadi pemutar video, link gambar menjadi foto, dan link web menjadi
                            kartu
                            pratinjau.
                        </p>
                    </div>

                    <div class="pt-2 border-t border-[#F1F5F9] flex items-center justify-end gap-2">
                        <button type="button" @click="linkModalOpen = false"
                            class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] text-xs font-semibold text-[#0F172A] hover:bg-[#F8FAFC] cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="insertLinkEmbed()" :disabled="linkLoading"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-semibold disabled:opacity-60 cursor-pointer">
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
                class="w-full max-w-md rounded-xl bg-white border border-[#E2E8F0] shadow-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#0F172A]">Unggah Foto Dokumentasi (Maks. 3 Sejajar)</h2>
                    <button type="button" @click="imageModalOpen = false"
                        class="text-[#64748B] hover:text-[#0F172A] cursor-pointer" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div x-show="inlineError"
                        class="rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-3 py-2 text-xs text-[#93000A]"
                        x-text="inlineError"></div>

                    <div>
                        <label for="admin_edit_doc_image" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                            Pilih 1–3 Foto Dokumentasi <span class="text-[#BA1A1A]">*</span>
                        </label>
                        <input type="file" id="admin_edit_doc_image" x-ref="inlinePhotoInput"
                            accept="image/jpeg,image/png,image/jpg,image/webp" multiple
                            class="w-full text-xs text-[#64748B] file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0F172A] file:text-white hover:file:bg-[#1E293B] cursor-pointer">
                        <p class="mt-1 text-[11px] text-[#64748B]">
                            Pilih 1 foto untuk tampilan penuh, atau 2–3 foto sekaligus untuk otomatis sejajar dalam 1 baris.
                        </p>
                    </div>

                    <div>
                        <label for="admin_edit_doc_caption" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                            Keterangan Foto / Galeri (Opsional)
                        </label>
                        <input type="text" id="admin_edit_doc_caption" x-model="inlineCaption" maxlength="200"
                            placeholder="Contoh: Dokumentasi rangkaian kegiatan di lapangan sekolah"
                            class="w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2 text-xs text-[#0F172A] focus:border-[#0F172A]">
                    </div>

                    <div class="pt-2 border-t border-[#F1F5F9] flex items-center justify-end gap-2">
                        <button type="button" @click="imageModalOpen = false"
                            class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] text-xs font-semibold text-[#0F172A] hover:bg-[#F8FAFC] cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="uploadInlinePhoto()" :disabled="inlineUploading"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-semibold disabled:opacity-60 cursor-pointer">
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
            Alpine.data('adminArticleEdit', () => ({
                previewUrl: @js($article->thumbnail ? $article->thumbnail_url : ''),
                contentHtml: @js(old('content', $article->content)),
                statusValue: @js(old('status', $article->status)),
                publishedAt: @js(old('published_at', $article->published_at?->format('Y-m-d\TH:i') ?? '')),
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
                    } catch (e) {
                        // Abaikan jika browser tidak mendukung defaultParagraphSeparator
                    }

                    this.$nextTick(() => {
                        const editor = this.$refs.editor;
                        if (!editor) return;

                        if (this.contentHtml) {
                            editor.innerHTML = this.normalizeInitialHtml(this.contentHtml);
                        }
                        this.syncContent();
                    });
                },

                setNow() {
                    const now = new Date();
                    const pad = (n) => String(n).padStart(2, '0');
                    this.publishedAt =
                        `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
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
                    this.contentHtml = (textOnly === '' && !hasMedia) ? '' : editor.innerHTML;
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
                            if (parts.length >= 2 && ['embed', 'shorts', 'live', 'v'].includes(parts[0])) {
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
                            body: JSON.stringify({ url: trimmed }),
                        });

                        const data = await response.json();
                        const safeHref = this.escapeHtml(data.url || trimmed);
                        const safeTitle = this.escapeHtml(data.title || data.domain || trimmed);
                        const safeDomain = this.escapeHtml(data.domain || '');
                        const safeDesc = data.description
                            ? `<p class="text-xs text-[#64748B] line-clamp-2 mt-1">${this.escapeHtml(data.description)}</p>`
                            : '';
                        const thumbHtml = data.image
                            ? `<img src="${this.escapeHtml(data.image)}" alt="${safeTitle}" class="link-preview-thumb" />`
                            : '';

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
                        (event.clipboardData || window.clipboardData)?.getData('text/plain') || ''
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
                                (Array.isArray(data.errors?.images) ? data.errors.images[0] : null) ||
                                'Gagal mengunggah foto.';
                            return;
                        }

                        const urls = Array.isArray(data.urls) ? data.urls : [];
                        if (urls.length === 0) {
                            this.inlineError = 'URL foto tidak ditemukan dari server.';
                            return;
                        }

                        const safeAlt = this.escapeHtml(data.caption || 'Dokumentasi kegiatan');
                        const captionHtml = data.caption
                            ? `<figcaption class="text-xs text-center text-[#64748B] mt-2">${this.escapeHtml(data.caption)}</figcaption>`
                            : '';

                        let figureHtml = '';
                        if (urls.length === 1) {
                            figureHtml =
                                `<figure class="my-5"><img src="${this.escapeHtml(urls[0])}" alt="${safeAlt}" class="w-full rounded-lg object-cover" />${captionHtml}</figure><p><br></p>`;
                        } else {
                            const gridCols = urls.length === 2 ? 'sm:grid-cols-2' : 'sm:grid-cols-3';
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
