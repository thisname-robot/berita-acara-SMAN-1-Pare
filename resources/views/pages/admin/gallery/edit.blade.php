@extends('layouts.admin')

@section('title', 'Kelola Galeri: ' . $gallery->title)
@section('breadcrumb', 'Kelola Galeri')

@section('content')
    <div x-data="galleryEditor()">
        <!-- Header Halaman -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#0F172A]">
                    Kelola Galeri Kegiatan
                </h1>
                <p class="mt-1 text-sm text-[#64748B]">
                    Perbarui informasi album, atur keterangan foto, hapus foto, atau tambah foto baru ke folder ini.
                </p>
            </div>

            <a href="{{ route('admin.galleries.index') }}"
                class="min-h-[44px] px-4 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm font-medium text-[#0F172A] hover:bg-[#F1F5F9] inline-flex items-center justify-center gap-2 transition-colors self-start sm:self-auto">
                <svg class="w-4 h-4 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <!-- Alert Error Validasi -->
        @if ($errors->any())
            <div role="alert"
                class="mb-6 rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-4 py-3.5 text-sm text-[#991B1B]">
                <p class="font-semibold mb-1">Terdapat kesalahan pada isian formulir:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Kolom Kiri (8 Kolom): Informasi Folder, Foto Tersimpan & Tambah Foto Baru -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- Kartu 1: Detail Folder Album -->
                    <section class="bg-white rounded-xl border border-[#E2E8F0] p-6">
                        <h2 class="font-display text-base font-semibold text-[#0F172A] mb-5">
                            Informasi Album Kegiatan
                        </h2>

                        <div class="space-y-5">
                            <div>
                                <label for="title" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                    Nama Folder / Judul Kegiatan <span class="text-[#DC2626]">*</span>
                                </label>
                                <input type="text" id="title" name="title"
                                    value="{{ old('title', $gallery->title) }}" required
                                    class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                    Deskripsi Singkat Kegiatan
                                </label>
                                <textarea id="description" name="description" rows="3"
                                    placeholder="Tuliskan ringkasan kegiatan, lokasi, atau peserta yang terlibat..."
                                    class="w-full px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">{{ old('description', $gallery->description) }}</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Kartu 2: Daftar Foto yang Sudah Tersimpan -->
                    <section class="bg-white rounded-xl border border-[#E2E8F0] p-6">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="font-display text-base font-semibold text-[#0F172A]">
                                    Foto Tersimpan di Folder
                                </h2>
                                <p class="text-xs text-[#64748B] mt-0.5">
                                    Ubah keterangan foto atau centang "Hapus" pada foto yang ingin dikeluarkan saat
                                    menyimpan.
                                </p>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-full bg-[#F1F5F9] border border-[#CBD5E1] text-xs font-semibold text-[#0F172A]">
                                {{ $gallery->photos->count() }} Foto
                            </span>
                        </div>

                        @if ($gallery->photos->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($gallery->photos as $photo)
                                    <div x-data="{ markedForDelete: false }"
                                        :class="markedForDelete ? 'border-[#FECACA] bg-[#FEF2F2]/60 opacity-75' :
                                            'border-[#E2E8F0] bg-[#F8FAFC]'"
                                        class="rounded-lg border overflow-hidden flex flex-col transition-colors">
                                        <div class="relative aspect-video bg-[#E2E8F0]">
                                            <img src="{{ asset('storage/' . $photo->image_path) }}"
                                                alt="{{ $photo->caption ?: 'Foto kegiatan ' . $loop->iteration }}"
                                                loading="lazy" class="w-full h-full object-cover">

                                            @if ($gallery->cover_image === $photo->image_path)
                                                <span
                                                    class="absolute top-2 left-2 px-2 py-0.5 rounded bg-[#0F172A]/85 text-white text-[11px] font-medium">
                                                    Sampul Aktif
                                                </span>
                                            @endif

                                            <span x-show="markedForDelete"
                                                class="absolute top-2 right-2 px-2 py-0.5 rounded bg-[#DC2626] text-white text-[11px] font-semibold"
                                                style="display: none;">
                                                Akan Dihapus
                                            </span>
                                        </div>

                                        <div class="p-3 space-y-2.5 flex-1 flex flex-col justify-between">
                                            <div>
                                                <label for="existing-caption-{{ $photo->id }}" class="sr-only">
                                                    Keterangan Foto {{ $loop->iteration }}
                                                </label>
                                                <input type="text" id="existing-caption-{{ $photo->id }}"
                                                    name="existing_captions[{{ $photo->id }}]"
                                                    value="{{ old('existing_captions.' . $photo->id, $photo->caption) }}"
                                                    :disabled="markedForDelete" placeholder="Keterangan foto (opsional)..."
                                                    class="w-full min-h-[38px] px-3 py-1.5 rounded-md border border-[#CBD5E1] bg-white text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0 disabled:bg-[#F1F5F9]">
                                            </div>

                                            <div class="pt-1 flex items-center justify-between">
                                                <label
                                                    class="inline-flex items-center gap-2 text-xs font-medium text-[#DC2626] cursor-pointer select-none">
                                                    <input type="checkbox" name="delete_photos[]"
                                                        value="{{ $photo->id }}" x-model="markedForDelete"
                                                        class="w-4 h-4 rounded border-[#CBD5E1] text-[#DC2626] focus:ring-[#DC2626]">
                                                    <span>Hapus foto</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div
                                class="rounded-lg border border-dashed border-[#CBD5E1] bg-[#F8FAFC] p-6 text-center text-xs text-[#64748B]">
                                Belum ada foto di dalam folder ini. Tambahkan foto baru pada bagian di bawah.
                            </div>
                        @endif
                    </section>

                    <!-- Kartu 3: Tambah Foto Baru ke Folder -->
                    <section class="bg-white rounded-xl border border-[#E2E8F0] p-6">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="font-display text-base font-semibold text-[#0F172A]">
                                    Tambah Foto Baru
                                </h2>
                                <p class="text-xs text-[#64748B] mt-0.5">
                                    Foto baru akan dikompresi otomatis ke WebP dan ditambahkan ke akhir album.
                                </p>
                            </div>
                            <span x-show="newItems.length > 0" x-text="newItems.length + ' Foto baru'"
                                class="px-2.5 py-1 rounded-full bg-[#ECFDF5] border border-[#A7F3D0] text-xs font-semibold text-[#047857]"
                                style="display: none;"></span>
                        </div>

                        <!-- Dropzone Foto Baru -->
                        <div @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false"
                            @drop.prevent="handleDrop($event)"
                            :class="dragging ? 'border-[#0F172A] bg-[#F1F5F9]' :
                                'border-[#CBD5E1] bg-[#F8FAFC] hover:bg-[#F1F5F9]/70'"
                            class="relative rounded-xl border-2 border-dashed p-7 text-center transition-colors">
                            <input x-ref="newFileInput" type="file" name="new_photos[]" multiple
                                accept="image/jpeg,image/png,image/webp" @change="handleFiles($event.target.files)"
                                class="sr-only" id="new-photos-input">

                            <div
                                class="mx-auto w-10 h-10 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] mb-2.5">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </div>

                            <p class="text-sm font-medium text-[#0F172A]">
                                Seret dan lepas foto tambahan ke sini, atau
                                <label for="new-photos-input"
                                    class="underline font-semibold text-[#0F172A] cursor-pointer hover:text-[#334155]">
                                    pilih dari perangkat
                                </label>
                            </p>
                            <p class="mt-1 text-xs text-[#64748B]">
                                Format JPG, PNG, atau WebP (maksimal 30 MB per file sebelum kompresi).
                            </p>
                        </div>

                        <!-- Grid Pratinjau Foto Baru -->
                        <div x-show="newItems.length > 0" class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4"
                            style="display: none;">
                            <template x-for="(item, index) in newItems" :key="item.id">
                                <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] overflow-hidden flex flex-col">
                                    <div class="relative aspect-video bg-[#E2E8F0]">
                                        <img :src="item.preview" :alt="'Pratinjau foto baru ' + (index + 1)"
                                            class="w-full h-full object-cover">

                                        <span
                                            class="absolute top-2 left-2 px-2 py-0.5 rounded bg-[#047857] text-white text-[11px] font-medium">
                                            Baru
                                        </span>

                                        <button type="button" @click="removeNewPhoto(index)"
                                            class="absolute top-2 right-2 w-8 h-8 rounded-lg bg-white/95 border border-[#E2E8F0] text-[#DC2626] hover:bg-[#FEF2F2] flex items-center justify-center transition-colors"
                                            :aria-label="'Batalkan foto baru ' + (index + 1)">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                                                stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="p-3 space-y-2 flex-1 flex flex-col justify-between">
                                        <p class="text-[11px] text-[#64748B] truncate" x-text="item.name"></p>
                                        <div>
                                            <label :for="'new-caption-' + index" class="sr-only">Keterangan Foto
                                                Baru</label>
                                            <input type="text" :id="'new-caption-' + index" name="new_captions[]"
                                                x-model="item.caption"
                                                placeholder="Tulis keterangan foto baru (opsional)..."
                                                class="w-full min-h-[38px] px-3 py-1.5 rounded-md border border-[#CBD5E1] bg-white text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan (4 Kolom): Pengaturan Publikasi & Sampul -->
                <div class="lg:col-span-4 space-y-6">
                    <section class="bg-white rounded-xl border border-[#E2E8F0] p-6 space-y-5">
                        <h2 class="font-display text-base font-semibold text-[#0F172A]">
                            Pengaturan Album
                        </h2>

                        <!-- Tanggal Kegiatan -->
                        <div>
                            <label for="event_date" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                Tanggal Kegiatan
                            </label>
                            <input type="date" id="event_date" name="event_date"
                                value="{{ old('event_date', $gallery->event_date?->format('Y-m-d')) }}"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                        </div>

                        <!-- Ganti Foto Sampul -->
                        <div>
                            <label for="cover_image" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                Ganti Sampul Folder <span class="text-xs font-normal text-[#64748B]">(Opsional)</span>
                            </label>

                            @if ($gallery->cover_image)
                                <div
                                    class="mb-3 rounded-lg overflow-hidden border border-[#E2E8F0] aspect-video bg-[#F1F5F9]">
                                    <img :src="coverPreview || '{{ asset('storage/' . $gallery->cover_image) }}'"
                                        alt="Sampul {{ $gallery->title }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div x-show="coverPreview"
                                    class="mb-3 rounded-lg overflow-hidden border border-[#E2E8F0] aspect-video bg-[#F1F5F9]"
                                    style="display: none;">
                                    <img :src="coverPreview" alt="Pratinjau sampul baru"
                                        class="w-full h-full object-cover">
                                </div>
                            @endif

                            <input type="file" id="cover_image" name="cover_image"
                                accept="image/jpeg,image/png,image/webp" @change="previewCover($event)"
                                class="block w-full text-xs text-[#475569] file:mr-3 file:min-h-[40px] file:px-3.5 file:py-2 file:rounded-lg file:border file:border-[#CBD5E1] file:bg-[#F8FAFC] file:text-xs file:font-semibold file:text-[#0F172A] hover:file:bg-[#F1F5F9]">
                            <p class="mt-1.5 text-[11px] text-[#64748B]">
                                Kosongkan jika tidak ingin mengganti foto sampul saat ini.
                            </p>
                        </div>

                        <!-- Status Publikasi -->
                        <div class="pt-3 border-t border-[#F1F5F9]">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1"
                                    {{ old('is_published', $gallery->is_published) ? 'checked' : '' }}
                                    class="mt-0.5 w-4 h-4 rounded border-[#CBD5E1] text-[#0F172A] focus:ring-[#0F172A]">
                                <span class="text-sm leading-snug">
                                    <span class="block font-medium text-[#0F172A]">Tayangkan di Portal Publik</span>
                                    <span class="block text-xs text-[#64748B]">Jika tidak dicentang, album disembunyikan
                                        sebagai draf.</span>
                                </span>
                            </label>
                        </div>

                        <!-- Tombol Simpan Perubahan -->
                        <div class="pt-2">
                            <button type="submit"
                                class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] flex items-center justify-center gap-2 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </section>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function galleryEditor() {
            return {
                dragging: false,
                newItems: [],
                coverPreview: null,
                dataTransfer: new DataTransfer(),

                handleFiles(fileList) {
                    Array.from(fileList).forEach((file) => {
                        if (!file.type.startsWith('image/')) return;

                        this.dataTransfer.items.add(file);
                        this.newItems.push({
                            id: crypto.randomUUID ? crypto.randomUUID() : Date.now() + Math.random(),
                            name: file.name,
                            preview: URL.createObjectURL(file),
                            caption: ''
                        });
                    });

                    this.$refs.newFileInput.files = this.dataTransfer.files;
                },

                handleDrop(event) {
                    this.dragging = false;
                    if (event.dataTransfer.files.length) {
                        this.handleFiles(event.dataTransfer.files);
                    }
                },

                removeNewPhoto(index) {
                    URL.revokeObjectURL(this.newItems[index].preview);
                    this.newItems.splice(index, 1);

                    const updatedTransfer = new DataTransfer();
                    Array.from(this.dataTransfer.files).forEach((file, i) => {
                        if (i !== index) updatedTransfer.items.add(file);
                    });

                    this.dataTransfer = updatedTransfer;
                    this.$refs.newFileInput.files = this.dataTransfer.files;
                },

                previewCover(event) {
                    const file = event.target.files[0];
                    if (file) {
                        if (this.coverPreview) URL.revokeObjectURL(this.coverPreview);
                        this.coverPreview = URL.createObjectURL(file);
                    } else {
                        this.coverPreview = null;
                    }
                }
            }
        }
    </script>
@endpush
