@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri SMAN 1 Pare')

@section('content')
    {{-- Header Detail Album --}}
    <section class="bg-palette-midnight text-palette-mint border-b border-palette-teal/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12 space-y-5">
            <div>
                <a href="{{ route('galleries.index') }}"
                    class="inline-flex items-center gap-1.5 text-label-md text-palette-teal hover:text-palette-mint transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali ke Daftar Galeri</span>
                </a>
            </div>

            <div class="space-y-3 max-w-4xl">
                <div class="flex flex-wrap items-center gap-3 text-body-sm text-palette-mint/75">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-palette-slate text-palette-mint text-label-sm">
                        <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                        {{ $gallery->event_date ? $gallery->event_date->translatedFormat('d F Y') : $gallery->created_at->translatedFormat('d F Y') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px] text-palette-teal">photo_library</span>
                        {{ $gallery->photos->count() }} Foto Dokumentasi
                    </span>
                    <span>•</span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px] text-palette-teal">person</span>
                        {{ $gallery->user->name ?? 'Redaksi Smansa' }}
                    </span>
                </div>

                <h1
                    class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-palette-mint">
                    {{ $gallery->title }}
                </h1>

                @if ($gallery->description)
                    <p class="font-body-md lg:font-body-lg text-body-md lg:text-body-lg text-palette-mint/80">
                        {{ $gallery->description }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- Grid Foto dalam Album --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
        @if ($gallery->photos->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach ($gallery->photos as $index => $photo)
                    <div onclick="openLightbox({{ $index }})"
                        class="group cursor-pointer overflow-hidden rounded-xl bg-palette-midnight text-palette-mint border border-palette-slate/40 shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col">
                        <div class="relative aspect-[4/3] bg-palette-slate overflow-hidden">
                            <img src="{{ asset('storage/' . $photo->image_path) }}"
                                alt="{{ $photo->caption ?? $gallery->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div
                                class="absolute inset-0 bg-palette-midnight/0 group-hover:bg-palette-midnight/30 transition-colors flex items-center justify-center">
                                <span
                                    class="material-symbols-outlined text-palette-mint opacity-0 group-hover:opacity-100 transition-opacity text-3xl bg-palette-midnight/80 p-2 rounded-full">
                                    zoom_in
                                </span>
                            </div>
                        </div>

                        @if ($photo->caption)
                            <div class="p-3.5 text-body-sm text-palette-mint/85 line-clamp-2">
                                {{ $photo->caption }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-xl bg-palette-midnight text-palette-mint p-10 text-center space-y-2">
                <span class="material-symbols-outlined text-4xl text-palette-teal">image_not_supported</span>
                <p class="text-body-md text-palette-mint/80">Belum ada foto yang diunggah ke dalam album ini.</p>
            </div>
        @endif

        {{-- Rekomendasi Album Lainnya --}}
        @if ($otherGalleries->count())
            <div class="mt-14 pt-8 border-t border-palette-midnight/15 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline-md text-headline-md text-palette-midnight">Album Kegiatan Lainnya</h2>
                    <a href="{{ route('galleries.index') }}"
                        class="text-label-md font-semibold text-palette-slate hover:text-palette-midnight">
                        Lihat Semua →
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($otherGalleries as $item)
                        <a href="{{ route('galleries.show', $item->slug) }}"
                            class="group flex items-center gap-4 p-3.5 rounded-xl bg-palette-midnight text-palette-mint border border-palette-slate/40 hover:bg-palette-slate transition-colors">
                            <div class="w-20 h-20 rounded-lg overflow-hidden bg-palette-slate shrink-0">
                                @if ($item->cover_image)
                                    <img src="{{ asset('storage/' . $item->cover_image) }}" alt="{{ $item->title }}"
                                        class="w-full h-full object-cover" />
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="material-symbols-outlined text-palette-mint/50">photo</span>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 space-y-1">
                                <h3 class="font-title-md text-title-md text-palette-mint line-clamp-1">
                                    {{ $item->title }}
                                </h3>
                                <p class="text-body-sm text-palette-mint/70">
                                    {{ $item->photos_count }} Foto •
                                    {{ $item->event_date ? $item->event_date->translatedFormat('d M Y') : '' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- Modal Lightbox Preview Foto --}}
    <div id="gallery-lightbox"
        class="fixed inset-0 z-50 hidden bg-palette-midnight/95 backdrop-blur-sm flex items-center justify-center p-4">
        <button type="button" onclick="closeLightbox()"
            class="absolute top-5 right-5 p-2 rounded-full bg-palette-slate text-palette-mint hover:bg-palette-teal hover:text-palette-midnight transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>

        <button type="button" onclick="prevPhoto()"
            class="absolute left-4 sm:left-8 p-2.5 rounded-full bg-palette-slate/80 text-palette-mint hover:bg-palette-teal hover:text-palette-midnight transition-colors">
            <span class="material-symbols-outlined">chevron_left</span>
        </button>

        <div class="max-w-4xl w-full flex flex-col items-center space-y-4">
            <img id="lightbox-img" src="" alt="Preview Foto"
                class="max-h-[75vh] w-auto rounded-xl border border-palette-teal/40 shadow-2xl object-contain" />
            <div class="text-center space-y-1 px-4">
                <p id="lightbox-caption" class="text-body-md text-palette-mint font-medium"></p>
                <span id="lightbox-counter" class="text-body-sm text-palette-teal block"></span>
            </div>
        </div>

        <button type="button" onclick="nextPhoto()"
            class="absolute right-4 sm:right-8 p-2.5 rounded-full bg-palette-slate/80 text-palette-mint hover:bg-palette-teal hover:text-palette-midnight transition-colors">
            <span class="material-symbols-outlined">chevron_right</span>
        </button>
    </div>
@endsection

@push('scripts')
    <script>
        const galleryPhotos = @json(
            $gallery->photos->map(fn($p) => [
                        'url' => asset('storage/' . $p->image_path),
                        'caption' => $p->caption ?? $gallery->title,
                    ])->values());

        let currentPhotoIndex = 0;

        function openLightbox(index) {
            if (!galleryPhotos.length) return;
            currentPhotoIndex = index;
            updateLightbox();
            document.getElementById('gallery-lightbox').classList.remove('hidden');
            document.body.classList.add('no-scroll');
        }

        function closeLightbox() {
            document.getElementById('gallery-lightbox').classList.add('hidden');
            document.body.classList.remove('no-scroll');
        }

        function updateLightbox() {
            const photo = galleryPhotos[currentPhotoIndex];
            document.getElementById('lightbox-img').src = photo.url;
            document.getElementById('lightbox-caption').textContent = photo.caption;
            document.getElementById('lightbox-counter').textContent = `${currentPhotoIndex + 1} / ${galleryPhotos.length}`;
        }

        function nextPhoto() {
            currentPhotoIndex = (currentPhotoIndex + 1) % galleryPhotos.length;
            updateLightbox();
        }

        function prevPhoto() {
            currentPhotoIndex = (currentPhotoIndex - 1 + galleryPhotos.length) % galleryPhotos.length;
            updateLightbox();
        }

        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('gallery-lightbox');
            if (modal.classList.contains('hidden')) return;

            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') nextPhoto();
            if (e.key === 'ArrowLeft') prevPhoto();
        });
    </script>
@endpush
