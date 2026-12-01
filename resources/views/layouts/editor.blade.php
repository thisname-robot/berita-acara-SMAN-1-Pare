<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Meja Redaksi Editor - SMAN 1 Pare')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
                        "body-sm": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "display-hero": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "code-inline": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "headline-lg-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "display-hero-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "title-md": ["Plus Jakarta Sans", "sans-serif"],
                    },
                    fontSize: {
                        "body-sm": ["13px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],
                        "label-sm": ["12px", {
                            lineHeight: "16px",
                            letterSpacing: "0.04em",
                            fontWeight: "600"
                        }],
                        "headline-sm": ["20px", {
                            lineHeight: "28px",
                            letterSpacing: "-0.01em",
                            fontWeight: "600"
                        }],
                        "headline-lg": ["32px", {
                            lineHeight: "40px",
                            letterSpacing: "-0.025em",
                            fontWeight: "600"
                        }],
                        "code-inline": ["13px", {
                            lineHeight: "18px",
                            fontWeight: "500"
                        }],
                        "label-md": ["14px", {
                            lineHeight: "20px",
                            letterSpacing: "0.01em",
                            fontWeight: "500"
                        }],
                        "headline-md": ["24px", {
                            lineHeight: "32px",
                            letterSpacing: "-0.015em",
                            fontWeight: "600"
                        }],
                        "body-lg": ["18px", {
                            lineHeight: "28px",
                            fontWeight: "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            lineHeight: "32px",
                            letterSpacing: "-0.02em",
                            fontWeight: "600"
                        }],
                        "body-md": ["15px", {
                            lineHeight: "24px",
                            fontWeight: "400"
                        }],
                        "title-md": ["16px", {
                            lineHeight: "24px",
                            letterSpacing: "-0.005em",
                            fontWeight: "600"
                        }],
                    },
                },
            },
        };
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @stack('styles')
</head>

@php
    $pendingReviewCount = \App\Models\Article::where('status', 'pending')->count();
    $pendingCommentCount = \App\Models\Comment::where('is_approved', false)->count();
    $editorUser = auth()->user();
@endphp

<body class="bg-surface font-body-md text-body-md text-on-surface antialiased" x-data="{ sidebarOpen: false }"
    @keydown.escape.window="sidebarOpen = false">

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" x-cloak x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-on-surface/40 backdrop-blur-[2px] lg:hidden" aria-hidden="true"></div>

        <!-- Sidebar Navigasi Editor -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-surface-container-lowest border-r border-outline-variant/60 flex flex-col transition-transform duration-200 ease-out lg:translate-x-0 lg:static lg:shrink-0"
            aria-label="Navigasi Meja Redaksi Editor">

            <!-- Identitas Redaksi -->
            <div
                class="h-16 px-5 border-b border-outline-variant/50 flex items-center justify-between bg-surface-container-low">
                <a href="{{ route('editor.dashboard') }}" class="flex items-center gap-3">
                    {{-- <div
                        class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">editorial_calendar</span>
                    </div> --}}
                    <div class="flex flex-col">
                        <span class="font-title-md text-title-md text-on-surface leading-tight">MEJA REDAKSI</span>
                        <span
                            class="text-[11px] font-semibold uppercase tracking-wider text-on-secondary-fixed-variant">
                            Portal SMAN 1 Pare
                        </span>
                    </div>
                </a>

                <button type="button" @click="sidebarOpen = false"
                    class="lg:hidden min-w-[36px] min-h-[36px] rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-highest"
                    aria-label="Tutup menu samping">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>

            <!-- Menu Utama Editor -->
            <nav class="flex-1 px-3.5 py-5 space-y-1.5 overflow-y-auto">
                <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-outline">
                    Kurasi &amp; Publikasi
                </p>

                <a href="{{ route('editor.dashboard') }}"
                    class="min-h-[42px] px-3 py-2.5 rounded-lg text-sm font-medium flex items-center justify-between transition-colors {{ request()->routeIs('editor.dashboard') && !request()->filled('status') ? 'bg-primary text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                        <span>Dashboard Redaksi</span>
                    </span>
                </a>

                <a href="{{ route('editor.dashboard', ['status' => 'pending']) }}"
                    class="min-h-[42px] px-3 py-2.5 rounded-lg text-sm font-medium flex items-center justify-between transition-colors {{ request()->routeIs('editor.dashboard') && request('status') === 'pending' ? 'bg-primary text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">pending_actions</span>
                        <span>Antrean Review</span>
                    </span>
                    @if ($pendingReviewCount > 0)
                        <span
                            class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ request('status') === 'pending' ? 'bg-surface-container-lowest text-on-surface' : 'bg-surface-container-highest text-on-surface' }}">
                            {{ $pendingReviewCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('editor.dashboard', ['status' => 'revision']) }}"
                    class="min-h-[42px] px-3 py-2.5 rounded-lg text-sm font-medium flex items-center justify-between transition-colors {{ request()->routeIs('editor.dashboard') && request('status') === 'revision' ? 'bg-primary text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">assignment_return</span>
                        <span>Naskah Revisi</span>
                    </span>
                </a>

                <a href="{{ route('editor.dashboard', ['status' => 'published']) }}"
                    class="min-h-[42px] px-3 py-2.5 rounded-lg text-sm font-medium flex items-center justify-between transition-colors {{ request()->routeIs('editor.dashboard') && request('status') === 'published' ? 'bg-primary text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">newspaper</span>
                        <span>Berita Terbit</span>
                    </span>
                </a>

                <div class="pt-4">
                    <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-outline">
                        Interaksi &amp; Portal
                    </p>

                    <a href="{{ route('editor.dashboard') }}#moderasi-komentar"
                        class="min-h-[42px] px-3 py-2.5 rounded-lg text-sm font-medium flex items-center justify-between text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors">
                        <span class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px]"
                                aria-hidden="true">mark_chat_unread</span>
                            <span>Moderasi Komentar</span>
                        </span>
                        @if ($pendingCommentCount > 0)
                            <span
                                class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-secondary-fixed text-on-secondary-fixed">
                                {{ $pendingCommentCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                        class="min-h-[42px] px-3 py-2.5 rounded-lg text-sm font-medium flex items-center justify-between text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors">
                        <span class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                            <span>Pratinjau Portal Publik</span>
                        </span>
                        <span class="material-symbols-outlined text-[16px] text-outline"
                            aria-hidden="true">open_in_new</span>
                    </a>
                </div>
            </nav>

            <!-- Profil Editor & Logout -->
            <div class="p-4 border-t border-outline-variant/50 bg-surface-container-low/70">
                <div class="flex items-center gap-3 mb-3">
                    <div
                        class="w-9 h-9 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-xs shrink-0">
                        {{ strtoupper(substr($editorUser->name ?? 'ED', 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-on-surface truncate">
                            {{ $editorUser->name ?? 'Editor Redaksi' }}</p>
                        <p class="text-[11px] text-on-surface-variant truncate">{{ $editorUser->email ?? '' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full min-h-[38px] px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-error-container/70 text-xs font-semibold text-on-surface hover:text-on-error-container inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">logout</span>
                        <span>Keluar dari Sesi</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header
                class="sticky top-0 z-30 h-16 bg-surface-container-lowest/90 backdrop-blur-md border-b border-outline-variant/50 px-gutter-mobile lg:px-gutter flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden min-w-[40px] min-h-[40px] rounded-lg border border-outline-variant bg-surface-container-low flex items-center justify-center text-on-surface"
                        aria-label="Buka menu navigasi editor">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>

                    <div class="flex items-center gap-2 text-xs text-on-surface-variant truncate">
                        <span class="font-semibold text-on-surface">Editor</span>
                        <span class="material-symbols-outlined text-[15px] text-outline"
                            aria-hidden="true">chevron_right</span>
                        <span class="truncate">@yield('breadcrumb', 'Dashboard Redaksi')</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <span
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low border border-outline-variant/60 text-xs font-medium text-on-surface-variant">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        <span>{{ now()->translatedFormat('d M Y') }}</span>
                    </span>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="flex-1">
                @yield('content')
            </main>

            <!-- Footer Ringkas Redaksi -->
            <footer
                class="border-t border-outline-variant/50 bg-surface-container-lowest px-gutter-mobile lg:px-gutter py-4 text-xs text-on-surface-variant flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>Sistem Manajemen Redaksi &amp; Publikasi — SMAN 1 Pare</span>
                <span>Peran Aktif: <strong class="text-on-surface">Editor / Guru Pembina</strong></span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
