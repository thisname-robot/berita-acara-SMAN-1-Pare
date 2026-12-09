@extends('layouts.admin')

@section('title', 'Kelola Kalender Akademik - Admin SMAN 1 Pare')

@section('content')
    <div class="flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Kalender Akademik</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola jadwal ujian, hari libur, pembagian rapor, dan kegiatan
                    sekolah.</p>
            </div>
            <a href="{{ route('admin.kalender.create') }}"
                class="inline-flex items-center justify-center gap-2 bg-[#0055A5] hover:bg-[#004080] text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Tambah Agenda</span>
            </a>
        </div>

        <!-- Flash Message -->
        @if (session('status'))
            <div
                class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Filter Bar -->
        <form action="{{ route('admin.kalender.index') }}" method="GET"
            class="bg-white p-4 rounded-xl border border-slate-200 shadow-2xs grid grid-cols-1 sm:grid-cols-5 gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama agenda..."
                class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:border-[#0055A5]">

            <select name="tahun" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="all">Semua Tahun Ajaran</option>
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}" @selected($academicYear === $year)>T.A. {{ $year }}</option>
                @endforeach
            </select>

            <select name="kategori" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="all">Semua Kategori</option>
                <option value="ujian" @selected($category === 'ujian')>Ujian / Asesmen</option>
                <option value="kegiatan" @selected($category === 'kegiatan')>Kegiatan Sekolah</option>
                <option value="rapor" @selected($category === 'rapor')>Pembagian Rapor</option>
                <option value="libur" @selected($category === 'libur')>Hari Libur</option>
                <option value="ppdb" @selected($category === 'ppdb')>SPMB / PPDB</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-3 py-2 rounded-lg cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'tahun', 'semester', 'kategori']))
                    <a href="{{ route('admin.kalender.index') }}"
                        class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel Agenda -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase">
                            <th class="py-3 px-4">Agenda</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Tahun / Smt</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($events as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4">
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-3 h-3 rounded-full mt-1 shrink-0"
                                            style="background-color: {{ $item->color_code }}"></span>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                                            @if ($item->description)
                                                <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">
                                                    {{ $item->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap text-slate-700 font-medium">
                                    {{ $item->formatted_date }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold text-white"
                                        style="background-color: {{ $item->color_code }}">
                                        {{ $item->category_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap text-slate-600">
                                    {{ $item->academic_year }} ({{ $item->semester }})
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->status_badge['class'] }}">
                                        {{ $item->status_badge['label'] }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.kalender.edit', $item) }}"
                                            class="p-1.5 text-slate-600 hover:text-[#0055A5] hover:bg-slate-100 rounded-lg"
                                            title="Edit">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                        <form action="{{ route('admin.kalender.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Hapus agenda akademik ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg cursor-pointer"
                                                title="Hapus">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">
                                    Belum ada data agenda kalender akademik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($events->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
