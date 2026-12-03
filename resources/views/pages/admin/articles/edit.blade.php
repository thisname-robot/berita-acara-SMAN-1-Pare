@extends('layouts.admin')

@section('title', 'Rubah Berita: ' . $article->title . ' — Portal Redaksi')
@section('breadcrumb', 'Rubah Berita')

@section('content')
    @php
        $existingTagNames = $article->tags->pluck('name')->implode(', ');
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
            class="mt-6 space-y-6">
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
                            <label for="excerpt" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Ringkasan / Lead Berita
                            </label>
                            <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
                                placeholder="Ringkasan singkat berita untuk halaman utama..."
                                class="w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2 text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">{{ old('excerpt', $article->excerpt) }}</textarea>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <label for="content" class="block text-xs font-semibold text-[#0F172A]">
                                    Isi Berita / Naskah <span class="text-[#BA1A1A]">*</span>
                                </label>

                                <div class="inline-flex rounded-lg bg-[#F1F5F9] p-0.5 border border-[#E2E8F0]">
                                    <button type="button" @click="editorTab = 'write'"
                                        :class="editorTab === 'write' ? 'bg-white text-[#0F172A] font-semibold shadow-2xs' :
                                            'text-[#64748B]'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Edit Naskah
                                    </button>
                                    <button type="button" @click="editorTab = 'preview'"
                                        :class="editorTab === 'preview' ? 'bg-white text-[#0F172A] font-semibold shadow-2xs' :
                                            'text-[#64748B]'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Pratinjau Gambar &amp; Teks
                                    </button>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between gap-2 px-3 py-2 rounded-t-lg bg-[#F8FAFC] border border-b-0 border-[#CBD5E1]">
                                <span class="text-[11px] text-[#64748B]">Sunting isi naskah atau sisipkan foto dokumentasi
                                    baru.</span>
                                <button type="button" @click="inlineError = ''; imageModalOpen = true"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-semibold transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]"
                                        aria-hidden="true">add_a_photo</span>
                                    <span>Sisipkan Foto</span>
                                </button>
                            </div>

                            <textarea x-show="editorTab === 'write'" x-ref="contentEditor" x-model="contentText" id="content" name="content"
                                rows="14" required
                                class="w-full rounded-b-lg border border-[#CBD5E1] px-3.5 py-2.5 text-sm leading-relaxed text-[#0F172A] focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] font-mono"></textarea>

                            <div x-show="editorTab === 'preview'" style="display: none;"
                                class="w-full min-h-[320px] rounded-b-lg border border-[#CBD5E1] bg-[#F8FAFC] p-5 text-sm text-[#0F172A] space-y-3">
                                <template x-if="contentText && contentText.trim().length > 0">
                                    <div x-html="contentText" class="space-y-3"></div>
                                </template>
                                <template x-if="!contentText || contentText.trim().length === 0">
                                    <p class="text-[#64748B] italic">Belum ada isi naskah untuk dipratinjau.</p>
                                </template>
                            </div>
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
                            <select id="status" name="status"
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

                        <div>
                            <label for="published_at" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                                Tanggal &amp; Waktu Publish
                            </label>
                            <input type="datetime-local" id="published_at" name="published_at"
                                value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                                class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] focus:border-[#0F172A]">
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
                                    <img :src="previewUrl" alt="Thumbnail Berita" class="w-full h-full object-cover">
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

                        <div class="space-y-2 pt-2 border-t border-[#F1F5F9]">
                            <label for="tags_text" class="block text-xs font-semibold text-[#0F172A]">
                                Tagar (Tags)
                            </label>
                            <input type="text" id="tags_text" name="tags_text" x-model="tagInput"
                                placeholder="Contoh: Prestasi, OSIS, LKS2026"
                                class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-xs text-[#0F172A] focus:border-[#0F172A]">

                            @if ($tags->isNotEmpty())
                                <div class="flex flex-wrap gap-1 pt-1">
                                    @foreach ($tags->take(8) as $tag)
                                        <button type="button" @click="appendTag('{{ $tag->name }}')"
                                            class="px-2 py-0.5 rounded-full text-[11px] bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#475569] transition-colors cursor-pointer">
                                            + #{{ $tag->name }}
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <button type="submit"
                            class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] transition-colors cursor-pointer">
                            Simpan Perubahan Artikel
                        </button>
                    </div>
                </div>
            </div>
        </form>

        {{-- Modal Sisipkan Foto Dokumentasi --}}
        <div x-show="imageModalOpen" style="display: none;" @keydown.escape.window="imageModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" role="dialog"
            aria-modal="true">
            <div @click.outside="imageModalOpen = false"
                class="w-full max-w-md rounded-xl bg-white border border-[#E2E8F0] shadow-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#0F172A]">Sisipkan Foto Dokumentasi</h2>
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
                            File Foto Dokumentasi <span class="text-[#BA1A1A]">*</span>
                        </label>
                        <input type="file" id="admin_edit_doc_image" x-ref="inlinePhotoInput"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="w-full text-xs text-[#64748B] file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0F172A] file:text-white hover:file:bg-[#1E293B] cursor-pointer">
                    </div>

                    <div>
                        <label for="admin_edit_doc_caption" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                            Keterangan Foto (Opsional)
                        </label>
                        <input type="text" id="admin_edit_doc_caption" x-model="inlineCaption" maxlength="200"
                            placeholder="Keterangan singkat foto kegiatan..."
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
                contentText: @js(old('content', $article->content)),
                tagInput: @js(old('tags_text', $existingTagNames)),
                editorTab: 'write',
                imageModalOpen: false,
                inlineCaption: '',
                inlineUploading: false,
                inlineError: '',

                handleFileChange(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previewUrl = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                appendTag(tagName) {
                    const clean = tagName.replace(/^#/, '').trim();
                    if (!clean) return;
                    const current = this.tagInput ?
                        this.tagInput.split(',').map(t => t.trim()).filter(Boolean) :
                        [];
                    if (!current.some(t => t.toLowerCase() === clean.toLowerCase())) {
                        current.push(clean);
                        this.tagInput = current.join(', ');
                    }
                },

                insertAtCursor(snippet) {
                    const textarea = this.$refs.contentEditor;
                    if (!textarea) {
                        this.contentText += '\n' + snippet;
                        return;
                    }
                    const start = textarea.selectionStart ?? this.contentText.length;
                    const end = textarea.selectionEnd ?? this.contentText.length;
                    this.contentText =
                        this.contentText.substring(0, start) +
                        snippet +
                        this.contentText.substring(end);
                    this.$nextTick(() => {
                        textarea.focus();
                        const nextPos = start + snippet.length;
                        textarea.setSelectionRange(nextPos, nextPos);
                    });
                },

                escapeHtml(text) {
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                },

                async uploadInlinePhoto() {
                    const fileInput = this.$refs.inlinePhotoInput;
                    if (!fileInput || !fileInput.files.length) {
                        this.inlineError = 'Pilih file foto dokumentasi terlebih dahulu.';
                        return;
                    }

                    this.inlineUploading = true;
                    this.inlineError = '';

                    const formData = new FormData();
                    formData.append('image', fileInput.files[0]);
                    formData.append('caption', this.inlineCaption);

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')
                            ?.content || '{{ csrf_token() }}';
                        const response = await fetch(@js(route('admin.articles.upload-image')), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.inlineError = data.message || (data.errors && data.errors.image ?
                                data.errors.image[0] : 'Gagal mengunggah foto.');
                            return;
                        }

                        const safeAlt = this.escapeHtml(data.caption || 'Dokumentasi kegiatan');
                        const captionHtml = data.caption ?
                            '\n  <figcaption class="text-xs text-center text-[#64748B] mt-2">' +
                            this.escapeHtml(data.caption) + '</figcaption>' :
                            '';

                        const figureHtml = '\n<figure class="my-5">\n  <img src="' + data.url +
                            '" alt="' + safeAlt + '" class="w-full rounded-lg object-cover" />' +
                            captionHtml + '\n</figure>\n';

                        this.editorTab = 'write';
                        this.$nextTick(() => this.insertAtCursor(figureHtml));

                        fileInput.value = '';
                        this.inlineCaption = '';
                        this.imageModalOpen = false;
                    } catch (error) {
                        this.inlineError = 'Terjadi gangguan koneksi saat mengunggah foto.';
                    } finally {
                        this.inlineUploading = false;
                    }
                }
            }));
        });
    </script>
@endpush
