@extends('layouts.admin')

@section('title', 'Rubah Berita: ' . $article->title . ' — Portal Redaksi')
@section('breadcrumb', 'Rubah Berita')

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
            color: #0f172a;
        }

        .article-review-content blockquote {
            border-left: 4px solid #ff933e;
            background-color: #fff8e6;
            padding: 0.875rem 1rem;
            margin: 1.25rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
            font-style: italic;
            color: #1e293b;
        }

        .article-review-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .article-review-content figure {
            margin: 1.5rem 0;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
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
            color: #64748b;
        }
    </style>
@endpush

@section('content')
    @php
        $existingTagNames = $article->tags->pluck('name')->implode(', ');
    @endphp

    <div x-data="{
        previewUrl: '{{ $article->thumbnail ? $article->thumbnail_url : '' }}',
        tagInput: @js(old('tags_text', $existingTagNames)),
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
                <p class="text-xs text-[#64748B] mt-1">Periksa naskah dan foto dokumentasi, atur status publikasi, serta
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
                {{-- Kolom Utama Konten (8 Kolom): Judul, Ringkasan & Tampilan Review Isi Naskah --}}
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

                        {{-- Tampilan Review Isi Naskah & Foto Dokumentasi (Read-Only) --}}
                        <div class="pt-2">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-semibold text-[#0F172A] flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[18px] text-[#0284C7]"
                                        aria-hidden="true">article</span>
                                    <span>Tampilan Review Isi Naskah &amp; Dokumentasi</span>
                                </span>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#F1F5F9] text-[#475569]">
                                    Mode Review • {{ $article->read_time ?? '1 menit baca' }}
                                </span>
                            </div>

                            <div
                                class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-5 sm:p-6 text-sm text-[#0F172A] article-review-content">
                                @if (!empty(trim($article->content)))
                                    {!! $article->content !!}
                                @else
                                    <p class="text-[#64748B] italic">Belum ada isi naskah pada berita ini.</p>
                                @endif
                            </div>

                            {{-- <p class="mt-2 text-[11px] text-[#64748B]">
                                Isi naskah ditampilkan dalam mode review agar foto dokumentasi dan tata letak naskah
                                terlihat persis seperti saat ditinjau editor.
                            </p> --}}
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
    </div>
@endsection
