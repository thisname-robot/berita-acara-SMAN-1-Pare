@extends('layouts.writer')

@section('title', 'Sunting Berita: ' . $article->title . ' - Ruang Jurnalis SMAN 1 Pare')

@section('content')
    <div class="w-full min-h-screen bg-surface pb-space-xl" x-data="{
        previewUrl: '{{ $article->thumbnail ? $article->thumbnail_url : '' }}',
        contentText: @js(old('content', $article->content)),
        tagInput: @js(old('tags', $selectedTags ?? '')),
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
        wrapSelection(openTag, closeTag) {
            const textarea = this.$refs.contentEditor;
            if (!textarea) return;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selected = this.contentText.substring(start, end);
            const replacement = openTag + (selected || 'teks') + closeTag;
            this.contentText =
                this.contentText.substring(0, start) +
                replacement +
                this.contentText.substring(end);
            this.$nextTick(() => {
                textarea.focus();
                textarea.setSelectionRange(start + openTag.length, start + openTag.length + (selected || 'teks').length);
            });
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
                const response = await fetch('{{ route('writer.articles.upload-image') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (!response.ok) {
                    this.inlineError = data.message || (data.errors && data.errors.image ? data.errors.image[0] : 'Gagal mengunggah foto.');
                    return;
                }

                const safeAlt = this.escapeHtml(data.caption || 'Dokumentasi kegiatan SMAN 1 Pare');
                const captionHtml = data.caption ?
                    `\n  <figcaption class=&quot;text-xs text-center text-gray-500 mt-2&quot;>${this.escapeHtml(data.caption)}</figcaption>` :
                    '';

                const figureHtml = `\n<figure class=&quot;my-5&quot;>\n  <img src=&quot;${data.url}&quot; alt=&quot;${safeAlt}&quot; class=&quot;w-full rounded-xl object-cover&quot; />${captionHtml}\n</figure>\n`;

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
    }">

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
                class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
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
                                <label for="content" class="font-label-md text-label-md text-on-surface font-semibold">
                                    Isi Naskah Berita <span class="text-error">*</span>
                                </label>

                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-on-surface-variant"
                                        x-text="(contentText ? contentText.replace(/<[^>]*>/g, ' ').trim().split(/\s+/).filter(Boolean).length : 0) + ' kata'"></span>
                                    <div
                                        class="inline-flex rounded-lg bg-surface-container-low p-0.5 border border-outline-variant/60">
                                        <button type="button" @click="editorTab = 'write'"
                                            :class="editorTab === 'write' ?
                                                'bg-surface-container-lowest text-on-surface shadow-xs font-semibold' :
                                                'text-on-surface-variant'"
                                            class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                            Tulis Naskah
                                        </button>
                                        <button type="button" @click="editorTab = 'preview'"
                                            :class="editorTab === 'preview' ?
                                                'bg-surface-container-lowest text-on-surface shadow-xs font-semibold' :
                                                'text-on-surface-variant'"
                                            class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                            Pratinjau Hasil
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Toolbar Pemformatan Cepat + Upload Foto Dokumentasi --}}
                            <div
                                class="flex flex-wrap items-center justify-between gap-2 p-2 rounded-t-lg bg-surface-container-low border border-b-0 border-outline-variant">
                                <div class="flex flex-wrap items-center gap-1">
                                    <button type="button" @click="editorTab = 'write'; wrapSelection('<p>', '</p>')"
                                        class="px-2.5 py-1 rounded text-xs font-semibold bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant/60 text-on-surface cursor-pointer">
                                        &lt;p&gt; Paragraf
                                    </button>
                                    <button type="button" @click="editorTab = 'write'; wrapSelection('<h2>', '</h2>')"
                                        class="px-2.5 py-1 rounded text-xs font-semibold bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant/60 text-on-surface cursor-pointer">
                                        H2 Subjudul
                                    </button>
                                    <button type="button"
                                        @click="editorTab = 'write'; wrapSelection('<strong>', '</strong>')"
                                        class="px-2.5 py-1 rounded text-xs font-bold bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant/60 text-on-surface cursor-pointer">
                                        B
                                    </button>
                                    <button type="button" @click="editorTab = 'write'; wrapSelection('<em>', '</em>')"
                                        class="px-2.5 py-1 rounded text-xs italic bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant/60 text-on-surface cursor-pointer">
                                        I
                                    </button>
                                    <button type="button"
                                        @click="editorTab = 'write'; wrapSelection('<blockquote>', '</blockquote>')"
                                        class="px-2.5 py-1 rounded text-xs font-semibold bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant/60 text-on-surface cursor-pointer">
                                        Kutipan
                                    </button>
                                    <button type="button"
                                        @click="editorTab = 'write'; wrapSelection('<ul>\n  <li>', '</li>\n</ul>')"
                                        class="px-2.5 py-1 rounded text-xs font-semibold bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant/60 text-on-surface cursor-pointer">
                                        Daftar
                                    </button>
                                </div>

                                <button type="button" @click="inlineError = ''; imageModalOpen = true"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold bg-secondary-fixed hover:bg-secondary text-on-secondary-fixed transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]"
                                        aria-hidden="true">add_a_photo</span>
                                    <span>Sisipkan Foto Dokumentasi</span>
                                </button>
                            </div>

                            {{-- Area Editor Teks --}}
                            <textarea x-show="editorTab === 'write'" x-ref="contentEditor" x-model="contentText" id="content" name="content"
                                rows="14" required
                                class="w-full rounded-b-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 text-sm leading-relaxed text-on-surface placeholder:text-outline focus:outline-none focus:border-primary font-mono"></textarea>

                            {{-- Area Pratinjau Visual Artikel & Foto Dokumentasi --}}
                            <div x-show="editorTab === 'preview'" x-cloak
                                class="w-full min-h-[340px] rounded-b-lg border border-outline-variant bg-surface-container-lowest px-5 py-4 prose max-w-none text-sm leading-relaxed text-on-surface">
                                <template x-if="contentText && contentText.trim().length > 0">
                                    <div x-html="contentText"></div>
                                </template>
                                <template x-if="!contentText || contentText.trim().length === 0">
                                    <p class="text-on-surface-variant italic">Belum ada isi naskah yang ditulis untuk
                                        dipratinjau.</p>
                                </template>
                            </div>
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
                            <label for="tags"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Tagar / Kata Kunci
                            </label>
                            <input type="text" id="tags" name="tags" x-model="tagInput"
                                placeholder="Contoh: Prestasi, OSIS, LKS2026"
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">
                            <p class="mt-1 text-xs text-on-surface-variant">Pisahkan beberapa tagar dengan koma (,).</p>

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

        <!-- Modal Upload Foto Dokumentasi Kegiatan -->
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
                        <span>Unggah Foto Dokumentasi</span>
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
                            Pilih File Foto Kegiatan <span class="text-error">*</span>
                        </label>
                        <input type="file" id="inline_photo_file" x-ref="inlinePhotoInput"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-secondary-fixed file:text-on-secondary-fixed hover:file:bg-secondary file:transition-colors cursor-pointer">
                        <p class="mt-1 text-[11px] text-on-surface-variant">Format JPG, PNG, atau WebP (maksimal 3 MB).</p>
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
