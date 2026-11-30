<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Ruang Redaksi Jurnalis - SMAN 1 Pare')</title>

    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "palette-orange": "#ff933e",
                        "palette-amber": "#ffcb56",
                        "palette-cream": "#ffe9a9",
                        "palette-sky": "#73a5ca",

                        "secondary-fixed": "#e6f0f8",
                        surface: "#fffdf8",
                        background: "#fffdf8",
                        "primary-fixed-dim": "#ffcb56",
                        primary: "#ff933e",
                        "on-tertiary": "#18181b",
                        "on-primary": "#18181b",
                        "on-surface-variant": "#4b5563",
                        "tertiary-fixed-dim": "#ffcb56",
                        "primary-fixed": "#ffe9a9",
                        "surface-container-high": "#f4efe2",
                        "on-secondary": "#0f172a",
                        "surface-container": "#f7f3e8",
                        "inverse-on-surface": "#fffdf8",
                        "surface-container-highest": "#ffe9a9",
                        "surface-dim": "#ece6d8",
                        "on-error-container": "#93000a",
                        tertiary: "#73a5ca",
                        "outline-variant": "#e6dcc2",
                        "tertiary-fixed": "#e6f0f8",
                        "on-secondary-fixed": "#0f2942",
                        "on-primary-container": "#18181b",
                        "secondary-container": "#e6f0f8",
                        "surface-tint": "#ff933e",
                        "on-background": "#191c1e",
                        "primary-container": "#ffcb56",
                        error: "#ba1a1a",
                        "on-error": "#ffffff",
                        "secondary-fixed-dim": "#73a5ca",
                        "inverse-surface": "#1e293b",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#fff8e6",
                        "inverse-primary": "#ffcb56",
                        "on-secondary-container": "#1e3a52",
                        "surface-bright": "#fffdf8",
                        "error-container": "#ffdad6",
                        secondary: "#73a5ca",
                        "on-surface": "#191c1e",
                        "on-primary-fixed-variant": "#3d2408",
                        "on-tertiary-fixed-variant": "#0f2942",
                        "on-primary-fixed": "#18181b",
                        "surface-variant": "#f3ead4",
                        "on-tertiary-container": "#0f2942",
                        "on-tertiary-fixed": "#0f172a",
                        outline: "#7c7362",
                        "on-secondary-fixed-variant": "#1e3a52",
                        "tertiary-container": "#73a5ca",
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "space-sm": "0.5rem",
                        "space-xl": "2.5rem",
                        "gutter-mobile": "1rem",
                        "space-lg": "1.5rem",
                        gutter: "1.5rem",
                        "space-xs": "0.25rem",
                        "margin-mobile": "1.25rem",
                        "space-md": "1rem",
                        margin: "3rem",
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                        display: ["Plus Jakarta Sans", "sans-serif"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "code-inline": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "title-md": ["Plus Jakarta Sans"],
                    },
                    fontSize: {
                        "body-sm": ["13px", { lineHeight: "20px", fontWeight: "400" }],
                        "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.04em", fontWeight: "600" }],
                        "headline-sm": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "headline-md": ["24px", { lineHeight: "32px", letterSpacing: "-0.015em", fontWeight: "600" }],
                        "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "code-inline": ["13px", { lineHeight: "18px", fontWeight: "500" }],
                        "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "500" }],
                        "body-md": ["15px", { lineHeight: "24px", fontWeight: "400" }],
                        "title-md": ["16px", { lineHeight: "24px", letterSpacing: "-0.005em", fontWeight: "600" }],
                    },
                },
            },
        };
    </script>
    @stack('styles')
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface antialiased"
      x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false">

    <div class="min-h-screen flex">
        <!-- Overlay Mobile Sidebar -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-on-surface/40 backdrop-blur-[2px] lg:hidden"
             style="display: none;"
             aria-hidden="true"></div>

        <!-- Sidebar Navigasi Writer -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-68 bg-surface-container-lowest border-r border-outline-variant/60 flex flex-col transition-transform duration-200 ease-out lg:translate-x-0 lg:static lg:w-64 shrink-0">

            <!-- Brand Header Sidebar -->
            <div class="h-16 px-5 border-b border-outline-variant/50 bg-surface-container-low flex items-center justify-between">
                <a href="{{ route('writer.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_note</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-sm text-on-surface leading-tight tracking-tight">
                            REDAKSI SMANSA
                        </span>
                        <span class="text-[11px] font-semibold text-on-secondary-fixed bg-secondary-fixed px-1.5 py-0.2 rounded w-fit mt-0.5">
                            Panel Jurnalis
                        </span>
                    </div>
                </a>

                <button type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden min-w-[36px] min-h-[36px] rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-highest"
                        aria-label="Tutup menu samping">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>

            <!-- Tombol Utama: Tulis Berita -->
            <div class="p-4">
                <a href="#"
                   class="w-full min-h-[42px] inline-flex items-center justify-center gap-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-semibold text-sm px-4 py-2.5 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">add_circle</span>
                    <span>Tulis Berita Baru</span>
                </a>
            </div>

            <!-- Menu Navigasi Writer -->
            <nav class="flex-1 px-3 space-y-1 overflow-y-auto" aria-label="Menu navigasi jurnalis">
                <p class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-wider text-outline">
                    Workspace Penulis
                </p>

                <a href="{{ route('writer.dashboard') }}"
                   class="min-h-[42px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('writer.dashboard') && !request('status') ? 'bg-surface-container-highest text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('writer.dashboard') && !request('status') ? 'text-primary' : '' }}" aria-hidden="true">dashboard</span>
                    <span>Dashboard Redaksi</span>
                </a>

                <a href="{{ route('writer.dashboard', ['status' => 'draft']) }}"
                   class="min-h-[42px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'draft' ? 'bg-surface-container-highest text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">draft</span>
                    <span>Draf Tersimpan</span>
                </a>

                <a href="{{ route('writer.dashboard', ['status' => 'pending']) }}"
                   class="min-h-[42px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'pending' ? 'bg-surface-container-highest text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">hourglass_top</span>
                    <span>Menunggu Review</span>
                </a>

                <a href="{{ route('writer.dashboard', ['status' => 'revision']) }}"
                   class="min-h-[42px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'revision' ? 'bg-surface-container-highest text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">rate_review</span>
                    <span>Catatan Revisi</span>
                </a>

                <a href="{{ route('writer.dashboard', ['status' => 'published']) }}"
                   class="min-h-[42px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'published' ? 'bg-surface-container-highest text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
                    <span>Berita Tayang</span>
                </a>

                <div class="pt-4 mt-4 border-t border-outline-variant/50">
                    <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-outline">
                        Portal Sekolah
                    </p>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="min-h-[42px] flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">public</span>
                            <span>Lihat Portal Berita</span>
                        </span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                    </a>
                </div>
            </nav>

            <!-- Kartu Profil Writer & Tombol Keluar -->
            <div class="p-4 border-t border-outline-variant/50 bg-surface-container-low">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-secondary-fixed text-on-secondary-fixed font-bold text-sm flex items-center justify-center shrink-0 overflow-hidden">
                        @if (auth()->user()?->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()?->name ?? 'W', 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-on-surface truncate">
                            {{ auth()->user()?->name ?? 'Jurnalis Siswa' }}
                        </p>
                        <p class="text-[11px] text-on-surface-variant truncate">
                            {{ auth()->user()?->email ?? '' }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[38px] inline-flex items-center justify-center gap-1.5 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-error-container/60 text-on-surface hover:text-on-error-container text-xs font-semibold px-3 py-2 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">logout</span>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 h-16 bg-surface-container-lowest/90 backdrop-blur-md border-b border-outline-variant/50 px-gutter-mobile lg:px-gutter flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden min-w-[40px] min-h-[40px] rounded-lg bg-surface-container-low hover:bg-surface-container-highest flex items-center justify-center text-on-surface"
                            aria-label="Buka menu navigasi">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                    </button>

                    <div class="flex items-center gap-2 text-xs text-on-surface-variant truncate">
                        <span class="font-semibold text-on-surface">SMAN 1 Pare</span>
                        <span class="material-symbols-outlined text-[16px] text-outline" aria-hidden="true">chevron_right</span>
                        <span class="truncate">@yield('breadcrumb', 'Dashboard Jurnalis')</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low border border-outline-variant/50 text-xs text-on-surface-variant">
                        <span class="material-symbols-outlined text-[15px] text-secondary" aria-hidden="true">calendar_today</span>
                        <span>{{ now()->translatedFormat('d M Y') }}</span>
                    </span>
                </div>
            </header>

            <!-- Area Konten Halaman -->
            <main class="flex-1 p-gutter-mobile lg:p-gutter max-w-7xl w-full mx-auto">
                {{-- Alert Global Sukses --}}
                @if (session('status'))
                    <div role="status" class="mb-6 rounded-xl bg-secondary-fixed border border-secondary/50 px-4 py-3 text-sm text-on-secondary-fixed flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- Alert Global Error Validasi --}}
                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl bg-error-container border border-error/30 px-4 py-3 text-sm text-on-error-container">
                        <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                        <ul class="mt-1 list-disc list-inside text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer Ringkas Workspace -->
            <footer class="border-t border-outline-variant/40 bg-surface-container-lowest px-gutter-mobile lg:px-gutter py-4 text-xs text-on-surface-variant flex flex-col sm:flex-row items-center justify-between gap-2">
                <p>© {{ date('Y') }} Tim Redaksi &amp; Ekstrakurikuler Jurnalistik SMAN 1 Pare.</p>
                <p>Portal Informasi Sekolah</p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>

