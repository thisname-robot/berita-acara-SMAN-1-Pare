@extends('layouts.admin')

@section('title', 'Galeri Kegiatan')
@section('breadcrumb', 'Galeri Kegiatan')

@section('content')
    <div x-data="{ deleteModalOpen: false, deleteAction: '', deleteTitle: '' }" @keydown.escape.window="deleteModalOpen = false">

        <!-- Header Halaman & Tombol Aksi Utama -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#0F172A]">
                    Galeri Foto Kegiatan
                </h1>
                <p class="mt-1 text-sm text-[#64748B]">
                    Kelola folder dokumentasi dan foto kegiatan sekolah yang tampil di portal publik.
                </p>
            </div>

            <a href="{{ route('admin.galleries.create') }}"
                class="min-h-[44px] px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] inline-flex items-center justify-center gap-2 transition-colors self-start sm:self-auto shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Galeri Baru</span>
            </a>
        </div>

        <!-- Bar Pencarian & Filter -->
        <div class="mb-6 bg-white rounded-xl border border-[#E2E8F0] p-4">
            <form method="GET" action="{{ route('admin.galleries.index') }}"
                class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <label for="search" class="sr-only">Cari folder galeri</label>
                    <svg class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama kegiatan atau deskripsi album..."
                        class="w-full min-h-[44px] pl-10 pr-4 py-2 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                </div>

                <div class="sm:w-48">
                    <label for="status" class="sr-only">Filter status</label>
                    <select id="status" name="status" onchange="this.form.submit()"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Tayang (Publik)
                        </option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Disembunyikan (Draf)
                        </option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-[#CBD5E1] bg-[#F8FAFC] text-sm font-medium text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                        Cari
                    </button>

                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('admin.galleries.index') }}"
                            class="min-h-[44px] px-3.5 py-2 rounded-lg text-sm font-medium text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9] inline-flex items-center transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Daftar Grid Folder Galeri -->
        @if ($galleries->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($galleries as $gallery)
                    <article
                        class="group bg-white rounded-xl border border-[#E2E8F0] overflow-hidden flex flex-col justify-between transition-shadow hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.06)]">
                        <div>
                            <!-- Thumbnail Sampul Folder -->
                            <div class="relative aspect-video bg-[#F1F5F9] overflow-hidden border-b border-[#E2E8F0]">
                                @if ($gallery->cover_image)
                                    <img src="{{ asset('storage/' . $gallery->cover_image) }}"
                                        alt="Sampul {{ $gallery->title }}" loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-[#94A3B8]">
                                        <svg class="w-8 h-8 mb-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                        </svg>
                                        <span class="text-xs">Tanpa Sampul</span>
                                    </div>
                                @endif

                                <!-- Badge Status Publikasi -->
                                <div class="absolute top-3 left-3">
                                    @if ($gallery->is_published)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#ECFDF5]/95 border border-[#A7F3D0] text-[11px] font-semibold text-[#047857] backdrop-blur-[2px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                                            Tayang
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F8FAFC]/95 border border-[#CBD5E1] text-[11px] font-semibold text-[#475569] backdrop-blur-[2px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#64748B]"></span>
                                            Draf
                                        </span>
                                    @endif
                                </div>

                                <!-- Badge Jumlah Foto -->
                                <div class="absolute bottom-3 right-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#0F172A]/85 text-white text-xs font-medium backdrop-blur-[2px]">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                                            stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                        </svg>
                                        {{ $gallery->photos_count }} Foto
                                    </span>
                                </div>
                            </div>

                            <!-- Informasi Album -->
                            <div class="p-5">
                                <div class="flex items-center gap-2 text-xs text-[#64748B] mb-2">
                                    <time datetime="{{ $gallery->event_date?->format('Y-m-d') }}">
                                        {{ $gallery->event_date ? $gallery->event_date->translatedFormat('d M Y') : $gallery->created_at->translatedFormat('d M Y') }}
                                    </time>
                                    <span aria-hidden="true">•</span>
                                    <span class="truncate">Oleh {{ $gallery->user->name ?? 'Redaksi' }}</span>
                                </div>

                                <h2 class="font-display text-base font-bold text-[#0F172A] leading-snug line-clamp-2">
                                    {{ $gallery->title }}
                                </h2>

                                @if ($gallery->description)
                                    <p class="mt-2 text-xs text-[#475569] leading-relaxed line-clamp-2">
                                        {{ $gallery->description }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Kartu: Tombol Aksi -->
                        <div
                            class="px-5 py-3.5 bg-[#F8FAFC] border-t border-[#E2E8F0] flex items-center justify-between gap-2">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                class="min-h-[40px] px-3 py-1.5 rounded-lg border border-[#CBD5E1] bg-white text-xs font-semibold text-[#0F172A] hover:bg-[#F1F5F9] inline-flex items-center gap-1.5 transition-colors">
                                <svg class="w-3.5 h-3.5 text-[#475569]" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                                <span>Kelola Foto</span>
                            </a>

                            <button type="button"
                                @click="deleteModalOpen = true; deleteAction = '{{ route('admin.galleries.destroy', $gallery) }}'; deleteTitle = @js($gallery->title)"
                                class="min-h-[40px] px-3 py-1.5 rounded-lg text-xs font-medium text-[#BA1A1A] hover:bg-[#FEF2F2] inline-flex items-center gap-1.5 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($galleries->hasPages())
                <div class="mt-8">
                    {{ $galleries->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] px-6 py-16 text-center">
                <div
                    class="mx-auto w-12 h-12 rounded-xl bg-[#F1F5F9] border border-[#E2E8F0] text-[#475569] flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                    </svg>
                </div>

                <h2 class="font-display text-base font-bold text-[#0F172A]">
                    @if (request()->filled('search') || request()->filled('status'))
                        Folder galeri tidak ditemukan
                    @else
                        Belum ada album galeri kegiatan
                    @endif
                </h2>
                <p class="mt-1 text-sm text-[#64748B] max-w-md mx-auto">
                    @if (request()->filled('search') || request()->filled('status'))
                        Tidak ada dokumentasi kegiatan yang cocok dengan kata kunci atau filter yang dipilih.
                    @else
                        Mulai buat folder album pertama untuk mendokumentasikan kegiatan siswa dan acara sekolah.
                    @endif
                </p>

                <div class="mt-6">
                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('admin.galleries.index') }}"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm font-semibold text-[#0F172A] hover:bg-[#F1F5F9] inline-flex items-center gap-2 transition-colors">
                            Tampilkan Semua Album
                        </a>
                    @else
                        <a href="{{ route('admin.galleries.create') }}"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] inline-flex items-center gap-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Buat Folder Galeri Pertama</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- Modal Konfirmasi Hapus Folder Galeri -->
        <div x-show="deleteModalOpen" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F172A]/40 backdrop-blur-[4px]"
            role="dialog" aria-modal="true" aria-labelledby="delete-modal-title" style="display: none;">
            <div @click.outside="deleteModalOpen = false"
                class="w-full max-w-md rounded-xl bg-white border border-[#E2E8F0] p-6 shadow-xl">
                <h3 id="delete-modal-title" class="font-display text-lg font-bold text-[#0F172A]">
                    Hapus Folder Galeri?
                </h3>
                <p class="mt-2 text-sm text-[#475569] leading-relaxed">
                    Folder <strong class="text-[#0F172A]" x-text="deleteTitle"></strong> beserta seluruh foto di dalamnya
                    akan dihapus permanen dan tidak dapat dipulihkan.
                </p>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="button" @click="deleteModalOpen = false"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-[#CBD5E1] bg-white text-sm font-medium text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                        Batal
                    </button>

                    <form :action="deleteAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="min-h-[44px] px-4 py-2 rounded-lg bg-[#DC2626] text-white text-sm font-semibold hover:bg-[#B91C1C] transition-colors">
                            Ya, Hapus Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
