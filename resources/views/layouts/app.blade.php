<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Warta & Kabar Sekolah - SMAN 1 Pare')</title>

    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <style>
        @layer base {

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main> :first-child {
                margin-top: 0 !important;
            }

            main> :last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .no-scroll {
            overflow: hidden;
        }

        .article-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin: 0.75rem 0;
        }

        .article-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin: 0.75rem 0;
        }

        .article-content p,
        .article-content div {
            margin-bottom: 0.875rem;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // Custom Palette berdasarkan Logo SMAN 1 Pare
                        "palette-blue": "#00a8e8",
                        "palette-gold": "#f4e01c",
                        "palette-red": "#d62828",
                        "palette-sky": "#d9f2fc",

                        // Primary (Biru Perisai)
                        primary: "#0096d6",
                        "on-primary": "#ffffff",
                        "primary-container": "#bce8fb",
                        "on-primary-container": "#00293d",
                        "primary-fixed": "#bce8fb",
                        "primary-fixed-dim": "#5ec8f4",
                        "on-primary-fixed": "#001e2e",
                        "on-primary-fixed-variant": "#004c6e",
                        "inverse-primary": "#5ec8f4",

                        // Secondary (Kuning Emas Sayap)
                        secondary: "#e5cf00",
                        "on-secondary": "#18181b",
                        "secondary-container": "#fcf6b1",
                        "on-secondary-container": "#2e2900",
                        "secondary-fixed": "#fcf6b1",
                        "secondary-fixed-dim": "#f4e01c",
                        "on-secondary-fixed": "#1f1c00",
                        "on-secondary-fixed-variant": "#474000",

                        // Tertiary (Merah Nyala Api)
                        tertiary: "#d62828",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#ffdada",
                        "on-tertiary-container": "#410002",
                        "tertiary-fixed": "#ffdada",
                        "tertiary-fixed-dim": "#ffb3b3",
                        "on-tertiary-fixed": "#410002",
                        "on-tertiary-fixed-variant": "#7a0a0a",

                        // Background & Surface (Putih Buku & Tint Biru Lembut)
                        background: "#f8fcff",
                        "on-background": "#12181f",
                        surface: "#f8fcff",
                        "on-surface": "#12181f",
                        "surface-variant": "#e2eef5",
                        "on-surface-variant": "#425261",
                        "surface-dim": "#d8e6ef",
                        "surface-bright": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f1f8fc",
                        "surface-container": "#eaf3f9",
                        "surface-container-high": "#e2eef5",
                        "surface-container-highest": "#d7e7f0",
                        "surface-tint": "#0096d6",
                        "inverse-surface": "#18222c",
                        "inverse-on-surface": "#f1f8fc",

                        // Outline & Error
                        outline: "#6d7f8e",
                        "outline-variant": "#c2d4e0",
                        error: "#ba1a1a",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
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
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "display-hero": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "code-inline": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "display-hero-mobile": ["Plus Jakarta Sans"],
                        "body-md": ["Inter"],
                        "title-md": ["Plus Jakarta Sans"],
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
                        "display-hero": ["48px", {
                            lineHeight: "56px",
                            letterSpacing: "-0.03em",
                            fontWeight: "700"
                        }],
                        "headline-sm": ["20px", {
                            lineHeight: "28px",
                            letterSpacing: "-0.01em",
                            fontWeight: "600"
                        }],
                        "headline-lg": ["36px", {
                            lineHeight: "44px",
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
                        "headline-lg-mobile": ["26px", {
                            lineHeight: "34px",
                            letterSpacing: "-0.02em",
                            fontWeight: "600"
                        }],
                        "display-hero-mobile": ["32px", {
                            lineHeight: "40px",
                            letterSpacing: "-0.02em",
                            fontWeight: "700"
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
    @stack('styles')
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface antialiased">
    @if ($showNavbar ?? true)
        @include('partials.navbar')
    @endif

    <main class="w-full pt-16 lg:pt-20 bg-surface min-h-[calc(100vh-64px)]">
        @yield('content')
    </main>

    @if ($showFooter ?? true)
        @include('partials.footer')
    @endif
    @include('partials.scripts')
    @stack('scripts')
</body>

</html>
