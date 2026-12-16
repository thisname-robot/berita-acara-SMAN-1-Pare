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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap"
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

    <main class="w-full pt-16 lg:pt-20 bg-palette-mint text-palette-midnight min-h-[calc(100vh-64px)]">
        @yield('content')
    </main>

    @if ($showFooter ?? true)
        @include('partials.footer')
    @endif
    @include('partials.scripts')
    @stack('scripts')
</body>

</html>
