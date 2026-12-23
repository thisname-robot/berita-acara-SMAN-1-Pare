@extends('layouts.admin')

@section('title', 'Sunting Pengguna')
@section('breadcrumb', 'Sunting Pengguna')

@section('content')
    <div x-data="userEditForm()">
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-8 border-b border-[#E2E8F0]">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.04em] text-[#64748B] mb-1.5">
                    Administrasi &amp; Hak Akses
                </p>
                <h1
                    class="font-display text-[26px] sm:text-[32px] font-bold text-[#0F172A] leading-[1.2] tracking-[-0.025em]">
                    Sunting Pengguna
                </h1>
                <p class="mt-1.5 text-sm text-[#64748B]">
                    Perbarui identitas, peran redaksi, avatar, atau kata sandi untuk <strong
                        class="font-medium text-[#0F172A]">{{ $user->name }}</strong>.
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="min-h-[44px] px-4 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm font-semibold text-[#0F172A] hover:bg-[#F1F5F9] inline-flex items-center justify-center gap-2 transition-colors self-start sm:self-auto">
                <svg class="w-4 h-4 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75"
                    stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <!-- Alert Validasi -->
        @if ($errors->any())
            <div role="alert"
                class="mt-6 rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-4 py-3.5 text-sm text-[#991B1B]">
                <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data"
            @submit="submitting = true" class="mt-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Kolom Kiri (8 Kolom): Identitas & Ganti Kata Sandi -->
                <div class="lg:col-span-8 space-y-6">
                    <section
                        class="bg-white rounded-lg border border-[#E2E8F0] p-6 shadow-[0_1px_3px_0_rgba(15,23,42,0.04),0_1px_2px_-1px_rgba(15,23,42,0.02)] space-y-5">
                        <h2 class="font-display text-base font-semibold text-[#0F172A]">
                            Informasi Akun
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                    Nama Lengkap <span class="text-[#BA1A1A]">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                    required autocomplete="name"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                    Alamat Email <span class="text-[#BA1A1A]">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                    required autocomplete="email"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-[#F1F5F9]">
                            <div class="mb-4">
                                <h3 class="font-display text-sm font-semibold text-[#0F172A]">
                                    Ganti Kata Sandi
                                </h3>
                                <p class="text-xs text-[#64748B] mt-0.5">
                                    Kosongkan kedua kolom di bawah jika tidak ingin mengubah kata sandi.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="password" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                        Kata Sandi Baru
                                    </label>
                                    <div class="relative">
                                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                            autocomplete="new-password" placeholder="Minimal 8 karakter"
                                            class="w-full min-h-[44px] pl-3.5 pr-16 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                                        <button type="button" @click="showPassword = !showPassword"
                                            class="absolute right-2 top-1/2 -translate-y-1/2 min-h-[36px] px-2 flex items-center justify-center text-xs font-semibold text-[#64748B] hover:text-[#0F172A]"
                                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                            <span x-text="showPassword ? 'Tutup' : 'Lihat'"></span>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="password_confirmation"
                                        class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                        Konfirmasi Kata Sandi Baru
                                    </label>
                                    <input :type="showPassword ? 'text' : 'password'" id="password_confirmation"
                                        name="password_confirmation" autocomplete="new-password"
                                        placeholder="Ulangi kata sandi baru"
                                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#0F172A] focus:ring-0">
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan (4 Kolom): Peran, Avatar & Simpan -->
                <div class="lg:col-span-4 space-y-6">
                    <section
                        class="bg-white rounded-lg border border-[#E2E8F0] p-6 shadow-[0_1px_3px_0_rgba(15,23,42,0.04),0_1px_2px_-1px_rgba(15,23,42,0.02)] space-y-5">
                        <h2 class="font-display text-base font-semibold text-[#0F172A]">
                            Peran &amp; Foto Profil
                        </h2>

                        <div>
                            <label for="role" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                                Peran (Role) <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <select id="role" name="role" x-model="role" required
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white text-sm text-[#0F172A] focus:border-[#0F172A] focus:ring-0">
                                <option value="writer" @selected(old('role', $user->role) === 'writer')>Writer (Jurnalis Siswa)</option>
                                <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor (Guru Pembina / Humas)</option>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Tim IT Sekolah)</option>
                            </select>
                            <p class="mt-1.5 text-xs text-[#64748B]" x-text="roleDescriptions[role]"></p>
                        </div>

                        <!-- Avatar Upload & Preview -->
                        <div class="pt-3 border-t border-[#F1F5F9]">
                            <label for="avatar" class="block text-sm font-medium text-[#0F172A] mb-2">
                                Avatar <span class="text-xs font-normal text-[#64748B]">(Opsional)</span>
                            </label>

                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 aspect-square rounded-full bg-[#F1F5F9] border border-[#CBD5E1] overflow-hidden flex items-center justify-center shrink-0">
                                    <template x-if="avatarPreview">
                                        <img :src="avatarPreview" alt="Pratinjau avatar baru"
                                            class="w-full h-full object-cover object-top">
                                    </template>
                                    <template x-if="!avatarPreview">
                                        @if ($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}"
                                                alt="Avatar {{ $user->name }}"
                                                class="w-full h-full object-cover object-top">
                                        @else
                                            <span class="font-display text-sm font-bold text-[#0F172A]">
                                                {{ strtoupper(mb_substr($user->name, 0, 2)) }}
                                            </span>
                                        @endif
                                    </template>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <input type="file" id="avatar" name="avatar"
                                        accept="image/jpeg,image/png,image/webp" @change="previewAvatar($event)"
                                        class="block w-full text-xs text-[#475569] file:mr-2.5 file:min-h-[36px] file:px-3 file:py-1.5 file:rounded-lg file:border file:border-[#CBD5E1] file:bg-[#F8FAFC] file:text-xs file:font-semibold file:text-[#0F172A] hover:file:bg-[#F1F5F9]">
                                    <p class="mt-1 text-[11px] text-[#64748B]">JPG, PNG, WebP (maks. 4 MB, min. 200x200
                                        px).</p>
                                </div>
                            </div>
                        </div>

                        <!-- Metadata Singkat -->
                        <div class="pt-3 border-t border-[#F1F5F9] text-xs text-[#64748B] space-y-1">
                            <p>Terdaftar: <span
                                    class="text-[#0F172A] font-medium">{{ $user->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                            </p>
                            <p>Terakhir diubah: <span
                                    class="text-[#0F172A] font-medium">{{ $user->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                            </p>
                        </div>

                        <div class="pt-2">
                            <button type="submit" :disabled="submitting"
                                class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-[#0F172A] text-white text-sm font-semibold hover:bg-[#1E293B] flex items-center justify-center gap-2 transition-colors">
                                <span x-show="!submitting">Simpan Perubahan</span>
                                <span x-show="submitting" style="display: none;">Menyimpan...</span>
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
        function userEditForm() {
            return {
                role: @json(old('role', $user->role)),
                showPassword: false,
                submitting: false,
                avatarPreview: null,
                roleDescriptions: {
                    writer: 'Dapat membuat draf, mengunggah gambar, dan mengajukan artikel untuk direview.',
                    editor: 'Dapat meninjau, menyunting, merevisi, menyetujui artikel, serta memoderasi komentar.',
                    admin: 'Memiliki akses penuh ke akun pengguna, kategori, tag, menu, dan pengaturan sistem.'
                },
                previewAvatar(event) {
                    const file = event.target.files?.[0];
                    if (!file) {
                        this.avatarPreview = null;
                        return;
                    }
                    if (this.avatarPreview) {
                        URL.revokeObjectURL(this.avatarPreview);
                    }
                    this.avatarPreview = URL.createObjectURL(file);
                }
            };
        }
    </script>
@endpush
