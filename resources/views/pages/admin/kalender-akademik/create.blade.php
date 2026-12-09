@extends('layouts.admin')

@section('title', (isset($kalender) ? 'Edit' : 'Tambah') . ' Agenda Akademik - Admin SMAN 1 Pare')

@section('content')
    <div class="max-w-3xl flex flex-col gap-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    {{ isset($kalender) ? 'Edit Agenda Akademik' : 'Tambah Agenda Akademik' }}
                </h1>
                <p class="text-sm text-slate-500 mt-1">Isi detail jadwal kegiatan yang akan tampil di kalender publik.</p>
            </div>
            <a href="{{ route('admin.kalender.index') }}"
                class="text-sm font-medium text-slate-600 hover:text-slate-900 inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ isset($kalender) ? route('admin.kalender.update', $kalender) : route('admin.kalender.store') }}"
            method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs flex flex-col gap-5">
            @csrf
            @if (isset($kalender))
                @method('PUT')
            @endif

            <!-- Judul Agenda -->
            <div class="flex flex-col gap-1.5">
                <label for="title" class="text-sm font-semibold text-slate-800">Judul Agenda <span
                        class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $kalender->title ?? '') }}"
                    required placeholder="Contoh: Penilaian Sumatif Akhir Semester (PSAS) Ganjil"
                    class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0055A5]">
                @error('title')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal Mulai & Tanggal Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="start_date" class="text-sm font-semibold text-slate-800">Tanggal Mulai <span
                            class="text-red-500">*</span></label>
                    <input type="date" id="start_date" name="start_date"
                        value="{{ old('start_date', isset($kalender) ? $kalender->start_date->format('Y-m-d') : '') }}"
                        required
                        class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0055A5]">
                    @error('start_date')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="end_date" class="text-sm font-semibold text-slate-800">Tanggal Selesai <span
                            class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="date" id="end_date" name="end_date"
                        value="{{ old('end_date', isset($kalender) && $kalender->end_date ? $kalender->end_date->format('Y-m-d') : '') }}"
                        class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0055A5]">
                    <span class="text-xs text-slate-400">Kosongkan jika agenda hanya berlangsung 1 hari.</span>
                    @error('end_date')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Tahun Ajaran & Semester -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="academic_year" class="text-sm font-semibold text-slate-800">Tahun Ajaran <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="academic_year" name="academic_year"
                        value="{{ old('academic_year', $kalender->academic_year ?? '2026/2027') }}" required
                        placeholder="2026/2027"
                        class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0055A5]">
                    @error('academic_year')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="semester" class="text-sm font-semibold text-slate-800">Semester <span
                            class="text-red-500">*</span></label>
                    <select id="semester" name="semester" required
                        class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0055A5]">
                        <option value="Ganjil" @selected(old('semester', $kalender->semester ?? 'Ganjil') === 'Ganjil')>Ganjil</option>
                        <option value="Genap" @selected(old('semester', $kalender->semester ?? '') === 'Genap')>Genap</option>
                    </select>
                    @error('semester')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Kategori & Warna Penanda -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="category" class="text-sm font-semibold text-slate-800">Kategori Agenda <span
                            class="text-red-500">*</span></label>
                    <select id="category" name="category" required
                        class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0055A5]">
                        @php $selectedCat = old('category', $kalender->category ?? 'kegiatan'); @endphp
                        <option value="kegiatan" @selected($selectedCat === 'kegiatan')>Kegiatan Sekolah</option>
                        <option value="ujian" @selected($selectedCat === 'ujian')>Ujian / Asesmen</option>
                        <option value="rapor" @selected($selectedCat === 'rapor')>Pembagian Rapor</option>
                        <option value="libur" @selected($selectedCat === 'libur')>Hari Libur</option>
                        <option value="ppdb" @selected($selectedCat === 'ppdb')>SPMB / PPDB</option>
                    </select>
                    @error('category')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="color_code" class="text-sm font-semibold text-slate-800">Warna Penanda (Titik &
                        Badge)</label>
                    <div class="flex items-center gap-2">
                        <input type="color" id="color_picker"
                            value="{{ old('color_code', $kalender->color_code ?? '#0055A5') }}"
                            class="h-10 w-14 rounded border border-slate-300 cursor-pointer p-1 bg-white">
                        <input type="text" id="color_code" name="color_code" maxlength="7"
                            value="{{ old('color_code', $kalender->color_code ?? '#0055A5') }}" required
                            class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm font-mono uppercase">
                    </div>
                    @error('color_code')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="flex flex-col gap-1.5">
                <label for="description" class="text-sm font-semibold text-slate-800">Keterangan / Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                    placeholder="Catatan tambahan mengenai pelaksanaan kegiatan (opsional)..."
                    class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0055A5]">{{ old('description', $kalender->description ?? '') }}</textarea>
                @error('description')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Highlight Checkbox -->
            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="is_highlight" value="1" @checked(old('is_highlight', $kalender->is_highlight ?? false))
                    class="w-4 h-4 rounded border-slate-300 text-[#0055A5] focus:ring-[#0055A5]">
                <span class="text-sm text-slate-700">Tandai sebagai agenda prioritas / highlight</span>
            </label>

            <!-- Submit -->
            <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.kalender.index') }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                    class="bg-[#0055A5] hover:bg-[#004080] text-white text-sm font-semibold px-5 py-2.5 rounded-lg cursor-pointer">
                    {{ isset($kalender) ? 'Simpan Perubahan' : 'Simpan Agenda' }}
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('category');
            const colorPicker = document.getElementById('color_picker');
            const colorInput = document.getElementById('color_code');

            const defaultColors = {
                kegiatan: '#0055A5', // Biru
                ujian: '#D97706', // Amber / Oranye
                rapor: '#059669', // Hijau Emerald
                libur: '#DC2626', // Merah
                ppdb: '#7C3AED' // Ungu
            };

            categorySelect.addEventListener('change', function() {
                const chosen = defaultColors[this.value] || '#0055A5';
                colorPicker.value = chosen;
                colorInput.value = chosen;
            });

            colorPicker.addEventListener('input', function() {
                colorInput.value = this.value.toUpperCase();
            });

            colorInput.addEventListener('input', function() {
                if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                    colorPicker.value = this.value;
                }
            });
        });
    </script>
@endsection
