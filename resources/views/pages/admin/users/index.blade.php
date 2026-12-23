@extends('layouts.admin')

@section('title', 'Staf & Kontributor')
@section('breadcrumb', 'Staf & Kontributor')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-8 border-b border-[#E2E8F0]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B] mb-1.5">
                Administrasi &amp; Hak Akses
            </p>
            <h1 class="font-display text-[26px] sm:text-[32px] font-bold text-[#0F172A] leading-[1.2] tracking-[-0.025em]">
                Staf &amp; Kontributor
            </h1>
            <p class="mt-1.5 text-sm text-[#64748B]">
                Kelola akun administrator, editor, dan jurnalis siswa portal SMAN 1 Pare.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
            class="min-h-[44px] px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] inline-flex items-center gap-2 transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    @if (session('status'))
        <div role="status" class="mt-6 rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] px-4 py-3 text-sm text-[#047857]">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mt-6 rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-sm text-[#991B1B]">
            {{ session('error') }}
        </div>
    @endif

    <!-- Ringkasan Peran -->
    <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-[#E2E8F0] p-4">
            <p class="text-xs font-semibold uppercase text-[#64748B]">Total User</p>
            <p class="mt-2 font-display text-2xl font-bold text-[#0F172A] tabular-nums">{{ number_format($totalUsers) }}</p>
        </div>
        <div class="bg-white rounded-lg border border-[#E2E8F0] p-4">
            <p class="text-xs font-semibold uppercase text-[#64748B]">Admin</p>
            <p class="mt-2 font-display text-2xl font-bold text-[#0F172A] tabular-nums">{{ number_format($totalAdmins) }}
            </p>
        </div>
        <div class="bg-white rounded-lg border border-[#E2E8F0] p-4">
            <p class="text-xs font-semibold uppercase text-[#64748B]">Editor</p>
            <p class="mt-2 font-display text-2xl font-bold text-[#0F172A] tabular-nums">{{ number_format($totalEditors) }}
            </p>
        </div>
        <div class="bg-white rounded-lg border border-[#E2E8F0] p-4">
            <p class="text-xs font-semibold uppercase text-[#64748B]">Writer</p>
            <p class="mt-2 font-display text-2xl font-bold text-[#0F172A] tabular-nums">{{ number_format($totalWriters) }}
            </p>
        </div>
    </div>

    <!-- Filter Pencarian & Role -->
    <form action="{{ route('admin.users.index') }}" method="GET"
        class="mt-6 bg-white rounded-lg border border-[#E2E8F0] p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau email..."
            class="flex-1 min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">

        <select name="role"
            class="min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
            <option value="all" @selected(($filters['role'] ?? 'all') === 'all')>Semua Peran</option>
            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
            <option value="editor" @selected(($filters['role'] ?? '') === 'editor')>Editor</option>
            <option value="writer" @selected(($filters['role'] ?? '') === 'writer')>Writer</option>
        </select>

        <button type="submit"
            class="min-h-[42px] px-5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B]">
            Filter
        </button>
    </form>

    <!-- Tabel User -->
    <div class="mt-6 bg-white rounded-lg border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E2E8F0] text-sm">
                <thead class="bg-[#F8FAFC] text-xs font-semibold uppercase text-[#64748B]">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Pengguna</th>
                        <th class="px-5 py-3.5 text-left">Peran</th>
                        <th class="px-5 py-3.5 text-left">Artikel</th>
                        <th class="px-5 py-3.5 text-left">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($users as $user)
                        @php
                            $badgeMap = [
                                'admin' => 'bg-[#0F172A] text-white',
                                'editor' => 'bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A]',
                                'writer' => 'bg-[#F1F5F9] text-[#475569] border border-[#E2E8F0]',
                            ];
                        @endphp
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                                            class="w-9 h-9 aspect-square rounded-full object-cover object-top border border-[#E2E8F0] shrink-0">
                                    @else
                                        <span
                                            class="w-9 h-9 aspect-square rounded-full bg-[#F1F5F9] border border-[#CBD5E1] text-xs font-bold text-[#0F172A] flex items-center justify-center shrink-0">
                                            {{ strtoupper(mb_substr($user->name, 0, 2)) }}
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-[#0F172A]">{{ $user->name }}</p>
                                        <p class="text-xs text-[#64748B]">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $badgeMap[$user->role] ?? $badgeMap['writer'] }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-5 py-4 tabular-nums text-[#475569]">
                                {{ number_format($user->articles_count) }}
                            </td>
                            <td class="px-5 py-4 text-xs text-[#64748B] whitespace-nowrap">
                                {{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="px-3 py-1.5 rounded-lg border border-[#CBD5E1] text-xs font-semibold text-[#0F172A] hover:bg-[#F1F5F9]">
                                        Sunting
                                    </a>
                                    @if (auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-[#FECACA] text-xs font-semibold text-[#BA1A1A] hover:bg-[#FEF2F2]">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#64748B]">
                                Tidak ada data pengguna yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
