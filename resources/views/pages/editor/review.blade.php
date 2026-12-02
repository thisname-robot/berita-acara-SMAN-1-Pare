@extends('layouts.editor')

@section('title', 'Tinjau Naskah: ' . $article->title . ' - Meja Redaksi SMAN 1 Pare')
@section('breadcrumb', 'Tinjau & Kurasi Naskah')

@push('styles')
    <style>
        .article-review-content p {
            margin-bottom: 1rem;
            line-height: 1.75;
        }

        .article-review-content h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #191c1e;
        }

        .article-review-content blockquote {
            border-left: 4px solid #ff933e;
            background-color: #fff8e6;
            padding: 0.875rem 1rem;
            margin: 1.25rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
            font-style: italic;
            color: #3d2408;
        }

        .article-review-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .article-review-content figure {
            margin: 1.5rem 0;
            background-color: #fff8e6;
            border: 1px solid #e6dcc2;
            border-radius: 0.75rem;
            padding: 0.75rem;
        }

        .article-review-content img {
            width: 100%;
            height: auto;
            max-height: 460px;
            object-fit: cover;
            border-radius: 0.5rem;
            display: block;
        }

        .article-review-content figcaption {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            text-align: center;
            color: #4b5563;
        }
    </style>
@endpush

@section('content')
    <div class="w-full min-h-screen bg-surface pb-space-xl" x-data="{
        decision: '{{ old('decision', 'approve') }}',
        previewUrl: '{{ $article->thumbnail ? $article->thumbnail_url : '' }}',
        tagInput: @js(old('tags', $selectedTags ?? '')),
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
                                Pemeriksaan Kelayakan &amp; Kurasi Redaksi
                            </span>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container-highest text-on-surface">
                                Penulis: {{ $article->user->name ?? 'Jurnalis Siswa' }}
                            </span>
                        </div>
                        <h1
                            class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight mt-1">
                            Tinjau &amp; Kurasi Berita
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

                <!-- Kolom Kiri (8 Kolom): Metadata Judul & Pratinjau Baca Isi Naskah -->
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

                        <!-- Pratinjau Isi Naskah Berita (Read-Only + Render Gambar Dokumentasi) -->
                        <div class="pt-2">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span
                                    class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[18px] text-secondary"
                                        aria-hidden="true">article</span>
                                    <span>Pratinjau Isi Naskah &amp; Dokumentasi</span>
                                </span>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-surface-container-low border border-outline-variant/60 text-on-surface-variant">
                                    Mode Baca (Hanya-Tinjau) • {{ $article->read_time ?? '1 menit baca' }}
                                </span>
                            </div>

                            <div
                                class="rounded-xl border border-outline-variant/80 bg-surface p-5 sm:p-6 text-on-surface text-sm sm:text-[15px] article-review-content">
                                @if (!empty(trim($article->content)))
                                    {!! $article->content !!}
                                @else
                                    <p class="text-on-surface-variant italic">Naskah belum memiliki konten teks.</p>
                                @endif
                            </div>

                            <p class="mt-2 text-xs text-on-surface-variant">
                                Jika terdapat kesalahan penulisan isi naskah atau foto kurang sesuai, pilih <strong>Minta
                                    Revisi</strong> di panel kanan agar diperbaiki oleh penulis.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (4 Kolom): Metadata & Keputusan Redaksi -->
                <div class="lg:col-span-4 flex flex-col gap-space-lg">
                    <!-- Kategori, Tagar & Thumbnail -->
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

                    <!-- Panel Keputusan Redaksi -->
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

                        <!-- Opsi Sorotan saat Approve -->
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

                        <!-- Catatan Revisi saat Minta Revisi -->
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
