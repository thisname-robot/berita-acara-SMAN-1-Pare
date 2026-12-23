<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Masuk Akun - SMAN 1 Pare</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // Custom Palette sesuai gambar referensi
                        "palette-midnight": "#131b2b",
                        "palette-slate": "#2f4a63",
                        "palette-teal": "#5b91a3",
                        "palette-mint": "#cfeae0",

                        // Primary (Fitur Utama & Aksen Interaktif - Steel Teal #5b91a3 & Mint #cfeae0)
                        primary: "#5b91a3",
                        "on-primary": "#131b2b",
                        "primary-container": "#2f4a63",
                        "on-primary-container": "#cfeae0",
                        "primary-fixed": "#cfeae0",
                        "primary-fixed-dim": "#5b91a3",
                        "on-primary-fixed": "#131b2b",
                        "on-primary-fixed-variant": "#131b2b",
                        "inverse-primary": "#2f4a63",

                        // Secondary (Fitur Pendukung, Badge & Highlight - Slate Blue #2f4a63)
                        secondary: "#2f4a63",
                        "on-secondary": "#cfeae0",
                        "secondary-container": "#5b91a3",
                        "on-secondary-container": "#131b2b",
                        "secondary-fixed": "#cfeae0",
                        "secondary-fixed-dim": "#5b91a3",
                        "on-secondary-fixed": "#131b2b",
                        "on-secondary-fixed-variant": "#131b2b",

                        // Tertiary (Aksen Fitur/Tag Lembut - Mint Ice #cfeae0)
                        tertiary: "#cfeae0",
                        "on-tertiary": "#131b2b",
                        "tertiary-container": "#2f4a63",
                        "on-tertiary-container": "#cfeae0",
                        "tertiary-fixed": "#cfeae0",
                        "tertiary-fixed-dim": "#5b91a3",
                        "on-tertiary-fixed": "#131b2b",
                        "on-tertiary-fixed-variant": "#131b2b",

                        // Background Utama (Midnight Navy #131b2b) & Card/Surface
                        background: "#131b2b",
                        "on-background": "#cfeae0",
                        surface: "#131b2b",
                        "on-surface": "#cfeae0",
                        "surface-variant": "#2f4a63",
                        "on-surface-variant": "#cfeae0",
                        "surface-dim": "#0e1420",
                        "surface-bright": "#2f4a63",
                        // Card & Container Surfaces
                        "surface-container-lowest": "#182336",
                        "surface-container-low": "#1d293e",
                        "surface-container": "#24344d",
                        "surface-container-high": "#2f4a63",
                        "surface-container-highest": "#395975",
                        "surface-tint": "#5b91a3",
                        "inverse-surface": "#cfeae0",
                        "inverse-on-surface": "#131b2b",

                        // Outline & Error
                        outline: "#5b91a3",
                        "outline-variant": "#2f4a63",
                        error: "#ff897d",
                        "on-error": "#131b2b",
                        "error-container": "#690005",
                        "on-error-container": "#ffdad6",
                    },
                    fontFamily: {
                        "sans": ["Inter", "sans-serif"],
                        "display": ["Plus Jakarta Sans", "sans-serif"],
                    },
                },
            },
        };
    </script>
    <style>
        body {
            font-family: "Inter", sans-serif;
            background-color: #131b2b;
            color: #cfeae0;
            overscroll-behavior: none;
        }

        h1,
        h2,
        .font-display {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-surface text-on-surface antialiased relative overflow-x-hidden">
    <!-- Aksen latar lembut -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-palette-slate/35 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-palette-teal/20 blur-3xl"></div>
    </div>

    <main class="relative min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Panel Kiri: Identitas Sekolah (Desktop) -->
        <section
            class="hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-between p-12 xl:p-16 bg-surface-dim border-r border-outline-variant/40">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[26px]">school</span>
                </div>
                <div>
                    <p class="font-display font-bold text-base text-on-surface tracking-tight">SMAN 1 Pare</p>
                    <p class="text-xs text-on-surface-variant/75">Portal Redaksi &amp; Informasi Publik</p>
                </div>
            </div>

            <div class="max-w-xl space-y-5">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-low border border-outline/40 text-xs font-semibold text-tertiary">
                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                    Akses Civitas Akademika
                </span>
                <h2 class="font-display text-4xl xl:text-5xl font-bold tracking-tight text-on-surface leading-tight">
                    Kelola warta, agenda, dan layanan sekolah dalam satu pintu.
                </h2>
                <p class="text-base text-on-surface-variant/85 leading-relaxed">
                    Masuk menggunakan akun resmi untuk menyusun draf berita, meninjau publikasi, memoderasi komentar,
                    serta memperbarui informasi kegiatan SMAN 1 Pare.
                </p>
            </div>

            <div
                class="flex items-center justify-between text-xs text-on-surface-variant/70 pt-6 border-t border-outline-variant/30">
                <span>Pare, Kabupaten Kediri, Jawa Timur</span>
                <span>T.A. {{ now()->year }}/{{ now()->addYear()->year }}</span>
            </div>
        </section>

        <!-- Panel Kanan: Form Login -->
        <section class="lg:col-span-6 xl:col-span-5 flex items-center justify-center px-5 py-10 sm:px-8">
            <div
                class="w-full max-w-md bg-surface-container-lowest border border-outline-variant/50 rounded-2xl p-7 sm:p-9 shadow-2xl flex flex-col gap-6">

                <!-- Header Brand (Mobile & Form) -->
                <div class="flex flex-col items-center text-center gap-2">
                    <div
                        class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[28px]">lock_open</span>
                    </div>
                    <h1 class="font-display text-2xl font-bold tracking-tight text-on-surface">Masuk Portal SMANSA</h1>
                    <p class="text-sm text-on-surface-variant/80">
                        Masukkan email dan kata sandi akun Anda.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status"
                        class="p-3.5 rounded-xl bg-surface-container-high border border-primary/50 text-xs font-medium text-tertiary">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert"
                        class="p-3.5 rounded-xl bg-error-container text-on-error-container text-xs font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="text-sm font-medium text-on-surface">Alamat Email</label>
                        <div
                            class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface-container-low border border-outline-variant/60 focus-within:border-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px] text-primary">mail</span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                autocomplete="email" autofocus placeholder="nama@sman1pare.sch.id"
                                class="w-full bg-transparent text-sm text-on-surface placeholder:text-on-surface-variant/45 focus:outline-none" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="text-sm font-medium text-on-surface">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-xs font-medium text-primary hover:text-tertiary hover:underline">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div id="password-wrapper"
                            class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface-container-low border border-outline-variant/60 focus-within:border-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px] text-primary">lock</span>
                            <input id="password" name="password" type="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="w-full bg-transparent text-sm text-on-surface placeholder:text-on-surface-variant/45 focus:outline-none" />
                            <button type="button" id="toggle-password"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="text-on-surface-variant/70 hover:text-on-surface transition-colors cursor-pointer flex items-center">
                                <span id="toggle-password-icon"
                                    class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 cursor-pointer select-none pt-0.5">
                        <input type="checkbox" name="remember" @checked(old('remember'))
                            class="w-4 h-4 rounded border-outline-variant bg-surface-container-low accent-[#5b91a3] cursor-pointer" />
                        <span class="text-xs text-on-surface-variant/85">Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit"
                        class="mt-1 w-full py-3 px-4 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-tertiary hover:text-on-tertiary transition-colors cursor-pointer shadow-sm flex items-center justify-center gap-2">
                        <span>Masuk ke Akun</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>

                <div class="pt-3 border-t border-outline-variant/40 text-center">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center justify-center gap-1.5 text-sm font-medium text-primary hover:text-tertiary hover:underline transition-colors">
                        <span class="material-symbols-outlined text-[17px]">arrow_back</span>
                        <span>Kembali ke Beranda SMAN 1 Pare</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const icon = document.getElementById('toggle-password-icon');

            btn?.addEventListener('click', function() {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                if (icon) {
                    icon.textContent = isHidden ? 'visibility_off' : 'visibility';
                }
            });
        });
    </script>
</body>

</html>
