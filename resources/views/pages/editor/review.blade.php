@extends('layouts.editor')

@section('title', 'Tinjau Naskah: ' . $article->title . ' - Meja Redaksi SMAN 1 Pare')
@section('breadcrumb', 'Tinjau & Kurasi Naskah')

@section('content')
    <div class="w-full min-h-screen bg-surface pb-space-xl" x-data="{
        decision: '{{ old('decision', 'approve') }}',
        previewUrl: '{{ $article->thumbnail ? $article->thumbnail_url : '' }}',
        contentText: @js(old('content', $article->content)),
        tagInput: @js(old('tags', $selectedTags ?? '')),
        editorTab: 'write',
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
                this.tagInput.split(',').map(t => t.trim()).filter(Boolean) : [];
            if (!current.some(t => t.toLowerCase() === clean.toLowerCase())) {
                current.push(clean);
                this.tagInput = current.join(', ');
            }
        }
    }">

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
                class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                @csrf
                @method('PUT')

                <!-- Kolom Kiri (8 Kolom): Judul, Ringkasan & Edit/Pratinjau Isi Naskah -->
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
                                <label for="content" class="font-label-md text-label-md text-on-surface font-semibold">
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
                                    <button type="button" @click="editorTab = 'preview'"
                                        :class="editorTab === 'preview' ?
                                            'bg-surface-container-lowest text-on-surface font-semibold shadow-2xs' :
                                            'text-on-surface-variant'"
                                        class="px-2.5 py-1 rounded-md text-xs transition-colors cursor-pointer">
                                        Pratinjau Gambar &amp; Teks
                                    </button>
                                </div>
                            </div>

                            <textarea x-show="editorTab === 'write'" x-model="contentText" id="content" name="content" rows="15" required
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 text-sm leading-relaxed text-on-surface focus:outline-none focus:border-primary font-mono"></textarea>

                            <div x-show="editorTab === 'preview'" style="display: none;"
                                class="w-full min-h-[340px] rounded-xl border border-outline-variant/80 bg-surface p-5 sm:p-6 text-on-surface text-sm sm:text-[15px] space-y-4">
                                <template x-if="contentText && contentText.trim().length > 0">
                                    <div x-html="contentText" class="space-y-4"></div>
                                </template>
                                <template x-if="!contentText || contentText.trim().length === 0">
                                    <p class="text-on-surface-variant italic">Naskah belum memiliki konten teks.</p>
                                </template>
                            </div>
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
                            <label for="tags"
                                class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">
                                Tagar
                            </label>
                            <input type="text" id="tags" name="tags" x-model="tagInput"
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-low px-3.5 py-2.5 text-sm text-on-surface focus:outline-none focus:border-primary">
                        </div>

                        <div>
                            <span class="block font-label-md text-label-md text-on-surface font-semibold mb-1.5">Thumbnail
                                (16:9)</span>
                            <div
                                class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container-low border border-outline-variant mb-2">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Thumbnail Berita" class="w-full h-full object-cover">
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
    </div>
@endsection
