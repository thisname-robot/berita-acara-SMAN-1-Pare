@extends('layouts.admin')

@section('title', 'Profil Akun Admin')
@section('breadcrumb', 'Profil Akun')

@section('content')
    @php
        $initials = collect(explode(' ', $user->name ?? 'Admin'))
            ->map(fn($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');

        $roleBadgeMap = [
            'admin' => 'bg-[#0F172A] text-white',
            'editor' => 'bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A]',
            'writer' => 'bg-[#F1F5F9] text-[#475569] border border-[#E2E8F0]',
        ];
    @endphp

    <div x-data="adminProfileModal({ openOnInit: {{ $errors->any() ? 'true' : 'false' }} })" @keydown.escape.window="closeModal()">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-8 border-b border-[#E2E8F0]">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B] mb-1.5">
                    Pengaturan Akun
                </p>
                <h1
                    class="font-display text-[26px] sm:text-[32px] font-bold text-[#0F172A] leading-[1.2] tracking-[-0.025em]">
                    Profil Akun Admin
                </h1>
                <p class="mt-1.5 text-sm text-[#64748B]">
                    Informasi identitas, hak akses redaksi, serta keamanan akun yang sedang aktif.
                </p>
            </div>

            <button type="button" @click="openModal()"
                class="min-h-[44px] px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] inline-flex items-center justify-center gap-2 transition-colors self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                </svg>
                <span>Edit Profil</span>
            </button>
        </div>

        <!-- Alert Status -->
        @if (session('status'))
            <div role="status"
                class="mt-6 rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] px-4 py-3.5 text-sm text-[#047857]">
                {{ session('status') }}
            </div>
        @endif

        <!-- Alert Validasi -->
        @if ($errors->any())
            <div role="alert"
                class="mt-6 rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-4 py-3.5 text-sm text-[#991B1B]">
                <p class="font-semibold mb-1">Perubahan profil gagal disimpan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Grid Identitas & Ringkasan -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kartu Identitas Utama (8 Kolom) -->
            <section
                class="lg:col-span-8 bg-white rounded-lg border border-[#E2E8F0] p-6 shadow-[0_1px_3px_0_rgba(15,23,42,0.04),0_1px_2px_-1px_rgba(15,23,42,0.02)]">
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-6 border-b border-[#F1F5F9]">
                    <div
                        class="w-20 h-20 aspect-square rounded-full bg-[#F1F5F9] border border-[#CBD5E1] overflow-hidden flex items-center justify-center shrink-0">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar {{ $user->name }}"
                                width="80" height="80" class="w-full h-full object-cover object-top">
                        @else
                            <span class="font-display text-xl font-bold text-[#0F172A]">
                                {{ strtoupper($initials ?: 'AD') }}
                            </span>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="font-display text-xl font-bold text-[#0F172A] truncate">
                                {{ $user->name }}
                            </h2>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $roleBadgeMap[$user->role] ?? $roleBadgeMap['writer'] }}">
                                {{ $user->role }}
                            </span>
                        </div>
                        <p class="text-sm text-[#64748B] truncate">{{ $user->email }}</p>
                        <div class="pt-1">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]">
                                Akun Internal Aktif
                            </span>
                        </div>
                    </div>
                </div>

                <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                    <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B]">ID Akun</dt>
                        <dd class="mt-1 font-medium text-[#0F172A] tabular-nums">#{{ $user->id }}</dd>
                    </div>
                    <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B]">Peran Sistem</dt>
                        <dd class="mt-1 font-medium text-[#0F172A] capitalize">{{ $user->role }}</dd>
                    </div>
                    <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B]">Terdaftar Sejak</dt>
                        <dd class="mt-1 font-medium text-[#0F172A]">
                            {{ $user->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </dd>
                    </div>
                    <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B]">Pembaruan Terakhir</dt>
                        <dd class="mt-1 font-medium text-[#0F172A]">
                            {{ $user->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Ringkasan Kontribusi Artikel (4 Kolom) -->
            <aside
                class="lg:col-span-4 bg-white rounded-lg border border-[#E2E8F0] p-6 shadow-[0_1px_3px_0_rgba(15,23,42,0.04),0_1px_2px_-1px_rgba(15,23,42,0.02)] space-y-4">
                <h2 class="font-display text-base font-semibold text-[#0F172A]">
                    Ringkasan Aktivitas
                </h2>

                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9]">
                        <dt class="text-[#64748B]">Total Naskah</dt>
                        <dd class="font-display font-bold text-[#0F172A] tabular-nums">{{ number_format($totalArticles) }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9]">
                        <dt class="text-[#64748B]">Terbit</dt>
                        <dd class="font-semibold text-[#047857] tabular-nums">{{ number_format($publishedCount) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9]">
                        <dt class="text-[#64748B]">Menunggu Review</dt>
                        <dd class="font-semibold text-[#B45309] tabular-nums">{{ number_format($pendingCount) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9]">
                        <dt class="text-[#64748B]">Perlu Revisi</dt>
                        <dd class="font-semibold text-[#93000A] tabular-nums">{{ number_format($revisionCount) }}</dd>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <dt class="text-[#64748B]">Akumulasi Tayangan</dt>
                        <dd class="font-display font-bold text-[#0F172A] tabular-nums">{{ number_format($totalViews) }}
                        </dd>
                    </div>
                </dl>
            </aside>
        </div>

        <!-- Modal Edit Profil -->
        <div x-show="modalOpen" x-transition.opacity @click.self="closeModal()" style="display: none;"
            class="fixed inset-0 z-50 bg-[#0F172A]/50 backdrop-blur-[2px] p-4 sm:p-6 flex items-center justify-center overflow-y-auto"
            role="dialog" aria-modal="true" aria-labelledby="edit-profile-modal-title">

            <div class="w-full max-w-xl rounded-xl bg-white border border-[#E2E8F0] shadow-xl overflow-hidden my-auto">
                <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between gap-4">
                    <div>
                        <h2 id="edit-profile-modal-title" class="font-display text-lg font-bold text-[#0F172A]">
                            Edit Profil Akun
                        </h2>
                        <p class="text-xs text-[#64748B]">Perbarui identitas, foto profil, atau kata sandi Anda.</p>
                    </div>
                    <button type="button" @click="closeModal()"
                        class="min-w-[38px] min-h-[38px] rounded-lg text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9] flex items-center justify-center"
                        aria-label="Tutup modal edit profil">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
                    @submit="submitting = true" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Avatar Upload & Preview -->
                    <div class="space-y-2.5">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-16 h-16 aspect-square rounded-full bg-[#F1F5F9] border border-[#CBD5E1] overflow-hidden flex items-center justify-center shrink-0">
                                <template x-if="avatarPreview">
                                    <img :src="avatarPreview" alt="Pratinjau avatar baru"
                                        class="w-full h-full object-cover object-top">
                                </template>
                                <template x-if="!avatarPreview">
                                    @if ($user->avatar)
                                        <img x-show="!removeAvatar" src="{{ asset('storage/' . $user->avatar) }}"
                                            alt="Avatar {{ $user->name }}"
                                            class="w-full h-full object-cover object-top">
                                        <span x-show="removeAvatar" style="display: none;"
                                            class="font-display text-base font-bold text-[#0F172A]">
                                            {{ strtoupper($initials ?: 'AD') }}
                                        </span>
                                    @else
                                        <span class="font-display text-base font-bold text-[#0F172A]">
                                            {{ strtoupper($initials ?: 'AD') }}
                                        </span>
                                    @endif
                                </template>
                            </div>

                            <div class="min-w-0 flex-1">
                                <label for="profile_avatar" class="block text-sm font-medium text-[#0F172A] mb-1">
                                    Foto Profil
                                </label>
                                <input type="file" id="profile_avatar" name="avatar"
                                    accept="image/jpeg,image/png,image/webp" @change="previewAvatar($event)"
                                    class="block w-full text-xs text-[#475569] file:mr-2.5 file:min-h-[36px] file:px-3 file:py-1.5 file:rounded-lg file:border file:border-[#CBD5E1] file:bg-[#F8FAFC] file:text-xs file:font-semibold file:text-[#0F172A] hover:file:bg-[#F1F5F9]">
                                <p class="mt-1 text-[11px] text-[#64748B]">Minimal 200x200 px, maks. 4 MB (otomatis 512x512
                                    WebP).</p>
                            </div>
                        </div>

                        @if ($user->avatar)
                            <label class="inline-flex items-center gap-2 text-xs text-[#475569] cursor-pointer">
                                <input type="hidden" name="remove_avatar" value="0">
                                <input type="checkbox" name="remove_avatar" value="1" x-model="removeAvatar"
                                    class="w-4 h-4 rounded border-[#CBD5E1] text-[#0F172A] focus:ring-[#0F172A]">
                                <span>Hapus foto profil saat ini</span>
                            </label>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="profile_name" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                Nama Lengkap <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <input type="text" id="profile_name" name="name"
                                value="{{ old('name', $user->name) }}" required
                                class="w-full min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                        </div>

                        <div>
                            <label for="profile_email" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                Email <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <input type="email" id="profile_email" name="email"
                                value="{{ old('email', $user->email) }}" required
                                class="w-full min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#F1F5F9] space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-[#0F172A]">Ganti Kata Sandi (Opsional)</span>
                            <button type="button" @click="showPassword = !showPassword"
                                class="text-xs font-semibold text-[#475569] hover:text-[#0F172A]"
                                x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'"></button>
                        </div>

                        <div>
                            <label for="profile_current_password" class="block text-xs font-medium text-[#475569] mb-1">
                                Kata Sandi Saat Ini (wajib jika mengganti kata sandi)
                            </label>
                            <input :type="showPassword ? 'text' : 'password'" id="profile_current_password"
                                name="current_password" autocomplete="current-password"
                                placeholder="Masukkan kata sandi saat ini"
                                class="w-full min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="profile_password" class="sr-only">Kata Sandi Baru</label>
                                <input :type="showPassword ? 'text' : 'password'" id="profile_password" name="password"
                                    autocomplete="new-password" placeholder="Kata sandi baru (min. 8)"
                                    class="w-full min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                            </div>
                            <div>
                                <label for="profile_password_confirmation" class="sr-only">Konfirmasi Kata Sandi</label>
                                <input :type="showPassword ? 'text' : 'password'" id="profile_password_confirmation"
                                    name="password_confirmation" autocomplete="new-password"
                                    placeholder="Ulangi kata sandi baru"
                                    class="w-full min-h-[42px] px-3.5 rounded-lg border border-[#CBD5E1] text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3 border-t border-[#F1F5F9]">
                        <button type="button" @click="closeModal()"
                            class="min-h-[42px] px-4 py-2 rounded-lg border border-[#CBD5E1] bg-white text-sm font-semibold text-[#0F172A] hover:bg-[#F1F5F9]">
                            Batal
                        </button>
                        <button type="submit" :disabled="submitting"
                            class="min-h-[42px] px-5 py-2 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B]">
                            <span x-show="!submitting">Simpan Perubahan</span>
                            <span x-show="submitting" style="display: none;">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function adminProfileModal({
            openOnInit = false
        }) {
            return {
                modalOpen: openOnInit,
                showPassword: false,
                submitting: false,
                removeAvatar: {{ old('remove_avatar') ? 'true' : 'false' }},
                avatarPreview: null,
                openModal() {
                    this.modalOpen = true;
                },
                closeModal() {
                    this.modalOpen = false;
                },
                previewAvatar(event) {
                    const file = event.target.files?.[0];
                    if (!file) {
                        this.avatarPreview = null;
                        return;
                    }
                    this.removeAvatar = false;
                    if (this.avatarPreview) {
                        URL.revokeObjectURL(this.avatarPreview);
                    }
                    this.avatarPreview = URL.createObjectURL(file);
                }
            };
        }
    </script>
@endpush
