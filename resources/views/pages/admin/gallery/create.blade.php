@extends('layouts.admin')

@section('title', 'Tambah Galeri Kegiatan')
@section('breadcrumb', 'Tambah Galeri Kegiatan')

@section('content')
    <div x-data="galleryUploader()">
        <!-- Header Halaman -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#0F172A]">
                    Tambah Galeri Kegiatan
                </h1>
                <p class="mt-1 text-sm text-[#64748B]">
                    Buat folder album dokumentasi dan unggah foto kegiatan sekolah.
                </p>
            </div>

            <a href="{{ Route::has('admin.galleries.index') ? route('admin.galleries.index') : route('admin.dashboard') }}"
                class="min-h-[44px] px-4 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm font-medium text-[#0F172A] hover:bg-[#F1F5F9] inline-flex items-center justify-center gap-2 transition-colors self-start sm:self-auto">
                <svg class="w-4 h-4 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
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

        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Kolom Kiri (8 Kolom): Informasi Folder & Unggah Banyak Foto -->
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
                                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                                    placeholder="Contoh: Class Meeting Semester Ganjil 2026"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                    Deskripsi Singkat Kegiatan
                                </label>
                                <textarea id="description" name="description" rows="3"
                                    placeholder="Tuliskan ringkasan kegiatan, lokasi, atau peserta yang terlibat..."
                                    class="w-full px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Kartu 2: Upload Multiple Foto Kegiatan -->
                    <section class="bg-white rounded-xl border border-[#E2E8F0] p-6">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="font-display text-base font-semibold text-[#0F172A]">
                                    Daftar Foto Kegiatan <span class="text-[#DC2626]">*</span>
                                </h2>
                                <p class="text-xs text-[#64748B] mt-0.5">
                                    Pilih beberapa foto sekaligus (JPG, PNG, WebP — maksimal 4 MB per foto).
                                </p>
                            </div>
                            <span x-show="items.length > 0" x-text="items.length + ' Foto dipilih'"
                                class="px-2.5 py-1 rounded-full bg-[#F1F5F9] border border-[#CBD5E1] text-xs font-semibold text-[#0F172A]"
                                style="display: none;"></span>
                        </div>

                        <!-- Dropzone -->
                        <div @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false"
                            @drop.prevent="handleDrop($event)"
                            :class="dragging ? 'border-[#0F172A] bg-[#F1F5F9]' :
                                'border-[#CBD5E1] bg-[#F8FAFC] hover:bg-[#F1F5F9]/70'"
                            class="relative rounded-xl border-2 border-dashed p-8 text-center transition-colors">
                            <input x-ref="fileInput" type="file" name="photos[]" multiple
                                accept="image/jpeg,image/png,image/webp" @change="handleFiles($event.target.files)"
                                class="sr-only" id="photos-input">

                            <div
                                class="mx-auto w-11 h-11 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] mb-3">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>

                            <p class="text-sm font-medium text-[#0F172A]">
                                Seret dan lepas foto ke area ini, atau
                                <label for="photos-input"
                                    class="underline font-semibold text-[#0F172A] cursor-pointer hover:text-[#334155]">
                                    pilih dari perangkat
                                </label>
                            </p>
                            <p class="mt-1 text-xs text-[#64748B]">
                                Disarankan rasio lanskap 16:9 atau 4:3 untuk tampilan portal terbaik.
                            </p>
                        </div>

                        <!-- Grid Pratinjau Foto & Input Caption -->
                        <div x-show="items.length > 0" class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4"
                            style="display: none;">
                            <template x-for="(item, index) in items" :key="item.id">
                                <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] overflow-hidden flex flex-col">
                                    <div class="relative aspect-video bg-[#E2E8F0]">
                                        <img :src="item.preview" :alt="'Pratinjau foto ' + (index + 1)"
                                            class="w-full h-full object-cover">

                                        <span x-show="index === 0"
                                            class="absolute top-2 left-2 px-2 py-0.5 rounded bg-[#0F172A]/85 text-white text-[11px] font-medium">
                                            Sampul Default
                                        </span>

                                        <button type="button" @click="removePhoto(index)"
                                            class="absolute top-2 right-2 w-8 h-8 rounded-lg bg-white/95 border border-[#E2E8F0] text-[#DC2626] hover:bg-[#FEF2F2] flex items-center justify-center transition-colors"
                                            :aria-label="'Hapus foto ' + (index + 1)">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                                                stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="p-3 space-y-2 flex-1 flex flex-col justify-between">
                                        <p class="text-[11px] text-[#64748B] truncate" x-text="item.name"></p>
                                        <div>
                                            <label :for="'caption-' + index" class="sr-only">Keterangan Foto</label>
                                            <input type="text" :id="'caption-' + index" name="captions[]"
                                                x-model="item.caption" placeholder="Tulis keterangan foto (opsional)..."
                                                class="w-full min-h-[38px] px-3 py-1.5 rounded-md border border-[#CBD5E1] bg-white text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 text-[11px] text-[#64748B]">
                                        <span class="truncate" x-text="item.name"></span>
                                        <span class="font-semibold text-[#0F172A] shrink-0"
                                            x-text="item.sizeLabel"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan (4 Kolom): Pengaturan Publikasi & Sampul Khusus -->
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
                                value="{{ old('event_date', now()->format('Y-m-d')) }}"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                        </div>

                        <!-- Foto Sampul Khusus (Opsional) -->
                        <div>
                            <label for="cover_image" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                Sampul Folder Khusus <span class="text-xs font-normal text-[#64748B]">(Opsional)</span>
                            </label>
                            <input type="file" id="cover_image" name="cover_image"
                                accept="image/jpeg,image/png,image/webp" @change="previewCover($event)"
                                class="block w-full text-xs text-[#475569] file:mr-3 file:min-h-[40px] file:px-3.5 file:py-2 file:rounded-lg file:border file:border-[#CBD5E1] file:bg-[#F8FAFC] file:text-xs file:font-semibold file:text-[#0F172A] hover:file:bg-[#F1F5F9]">
                            <p class="mt-1.5 text-[11px] text-[#64748B]">
                                Jika dikosongkan, foto pertama dalam album otomatis menjadi sampul folder.
                            </p>

                            <div x-show="coverPreview"
                                class="mt-3 rounded-lg overflow-hidden border border-[#E2E8F0] aspect-video"
                                style="display: none;">
                                <img :src="coverPreview" alt="Pratinjau sampul album"
                                    class="w-full h-full object-cover">
                            </div>
                        </div>

                        <!-- Status Publikasi -->
                        <div class="pt-3 border-t border-[#F1F5F9]">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1"
                                    {{ old('is_published', '1') == '1' ? 'checked' : '' }}
                                    class="mt-0.5 w-4 h-4 rounded border-[#CBD5E1] text-[#0F172A] focus:ring-[#0F172A]">
                                <span class="text-sm leading-snug">
                                    <span class="block font-medium text-[#0F172A]">Langsung Tayangkan</span>
                                    <span class="block text-xs text-[#64748B]">Tampilkan folder album ini di halaman Galeri
                                        portal publik.</span>
                                </span>
                            </label>
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="pt-2">
                            <button type="submit"
                                class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] flex items-center justify-center gap-2 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                                </svg>
                                <span>Simpan Album & Foto</span>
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
        function galleryUploader() {
            return {
                dragging: false,
                items: [],
                coverPreview: null,
                dataTransfer: new DataTransfer(),

                formatBytes(bytes) {
                    if (!bytes || bytes === 0) return '0 B';
                    const kb = bytes / 1024;
                    if (kb < 1024) {
                        return kb.toFixed(1) + ' KB';
                    }
                    const mb = kb / 1024;
                    return mb.toFixed(2) + ' MB';
                },

                handleFiles(fileList) {
                    Array.from(fileList).forEach((file) => {
                        if (!file.type.startsWith('image/')) return;

                        this.dataTransfer.items.add(file);
                        this.items.push({
                            id: crypto.randomUUID ? crypto.randomUUID() : Date.now() + Math.random(),
                            name: file.name,
                            sizeBytes: file.size,
                            sizeLabel: this.formatBytes(file.size),
                            preview: URL.createObjectURL(file),
                            caption: ''
                        });
                    });

                    this.$refs.fileInput.files = this.dataTransfer.files;
                },

                handleDrop(event) {
                    this.dragging = false;
                    if (event.dataTransfer.files.length) {
                        this.handleFiles(event.dataTransfer.files);
                    }
                },

                removePhoto(index) {
                    URL.revokeObjectURL(this.items[index].preview);
                    this.items.splice(index, 1);

                    const updatedTransfer = new DataTransfer();
                    Array.from(this.dataTransfer.files).forEach((file, i) => {
                        if (i !== index) updatedTransfer.items.add(file);
                    });

                    this.dataTransfer = updatedTransfer;
                    this.$refs.fileInput.files = this.dataTransfer.files;
                },

                previewCover(event) {
                    const file = event.target.files[0];
                    if (file) {
                        if (this.coverPreview) URL.revokeObjectURL(this.coverPreview);
                        this.coverPreview = URL.createObjectURL(file);
                    } else {
                        this.coverPreview = null;
                    }
                },

                formatBytes(bytes) {
                    if (!bytes || bytes === 0) return '0 B';
                    const kb = bytes / 1024;
                    if (kb < 1024) {
                        return kb.toFixed(1) + ' KB';
                    }
                    const mb = kb / 1024;
                    return mb.toFixed(2) + ' MB';
                },

                handleFiles(fileList) {
                    Array.from(fileList).forEach((file) => {
                        if (!file.type.startsWith('image/')) return;

                        this.dataTransfer.items.add(file);
                        this.items.push({
                            id: crypto.randomUUID ? crypto.randomUUID() : Date.now() + Math.random(),
                            name: file.name,
                            sizeBytes: file.size,
                            sizeLabel: this.formatBytes(file.size),
                            preview: URL.createObjectURL(file),
                            caption: ''
                        });
                    });

                    this.$refs.fileInput.files = this.dataTransfer.files;
                }
            }
        }
    </script>
@endpush
