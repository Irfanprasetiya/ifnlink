<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Omzetly.id — Pembukuan Kas, Mutasi &amp; Laba Agen BRILink</title>
    <meta name="description"
        content="Aplikasi pembukuan agen BRILink, konter pulsa, dan PPOB. Catat mutasi rekening, uang laci kasir, potongan admin bank, dan laba bersih multi-cabang otomatis." />
    <meta name="google-site-verification" content="BEdzi2zW-7tUjaCJNDfToBYMbPc2lxiUWRskPdnmXQc" />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <link rel="canonical" href="https://omzetly.id/" />

    <!-- Open Graph (WhatsApp / LinkedIn / Facebook) -->
    <meta property="og:locale" content="id_ID" />
    <meta property="og:site_name" content="Omzetly.id" />
    <meta property="og:title" content="Omzetly.id — Pembukuan Kas &amp; Laba Agen BRILink" />
    <meta property="og:description"
        content="Catat mutasi rekening, uang laci kasir, potongan admin, dan laba bersih per cabang secara real-time." />
    <meta property="og:url" content="https://omzetly.id/" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="https://omzetly.id/assets/images/dashAdmin.png" />
    <meta property="og:image:alt" content="Dashboard pemilik pembukuan agen BRILink Omzetly.id" />

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Omzetly.id — Pembukuan Kas &amp; Laba Agen BRILink" />
    <meta name="twitter:description"
        content="Catat mutasi rekening, uang laci kasir, dan laba bersih cabang otomatis dari HP maupun laptop." />
    <meta name="twitter:image" content="https://omzetly.id/assets/images/dashAdmin.png" />

    <link rel="icon" href="{{ asset('assets/images/logo/omzetly.png') }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo/omzetly.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet" />

    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "SoftwareApplication",
      "name": "Omzetly.id",
      "url": "https://omzetly.id/",
      "inLanguage": "id-ID",
      "applicationCategory": "BusinessApplication",
      "operatingSystem": "Web",
      "image": "https://omzetly.id/assets/images/dashAdmin.png",
      "description": "Aplikasi pembukuan SaaS untuk pencatatan transaksi, mutasi rekening, rekonsiliasi laci kasir, dan laporan laba rugi agen BRILink, konter pulsa, dan PPOB.",
      "offers": {
        "@@type": "Offer",
        "price": "0",
        "priceCurrency": "IDR",
        "description": "Uji coba gratis 14 hari"
      }
    }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui']
                    },
                    colors: {
                        ink: '#0f172a',
                        'ink-soft': '#475569',
                        surface: '#f8fafc',
                        brand: {
                            DEFAULT: '#2563eb',
                            glow: '#60a5fa'
                        },
                    },
                    boxShadow: {
                        soft: '0 10px 30px -10px rgba(15,23,42,0.06)',
                    },
                },
            },
        };
    </script>
    <style>
        html,
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background-color: #ffffff;
            color: #0f172a;
        }

        details>summary {
            list-style: none;
        }

        details>summary::-webkit-details-marker {
            display: none;
        }

        @keyframes marquee-scroll {
            0% {
                transform: translate3d(0, 0, 0);
            }

            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee-scroll 24s linear infinite;
            will-change: transform;
        }

        .marquee-wrapper:hover .animate-marquee {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-marquee {
                animation: none;
                flex-wrap: wrap;
                width: 100%;
                justify-content: center;
            }
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image:
                linear-gradient(to right, rgba(15, 23, 42, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.045) 1px, transparent 1px);
            mask-image: radial-gradient(ellipse 85% 75% at 50% 35%, #000 55%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 35%, #000 55%, transparent 100%);
        }
    </style>
</head>

<body class="bg-white text-slate-900 antialiased selection:bg-blue-600 selection:text-white">

    <!-- NAV -->
    <header id="nav" class="fixed inset-x-0 top-0 z-50 transition-all duration-300 border-b border-transparent">
        <div id="nav-inner"
            class="mx-auto mt-3 flex h-20 max-w-7xl items-center justify-between rounded-2xl px-4 transition-all duration-300 sm:mt-4 sm:px-6 lg:px-8">
            <a href="#beranda" class="flex items-center gap-2.5 group">
                <div
                    class="h-10 w-10 md:h-12 md:w-12 rounded-xl overflow-hidden border border-slate-200/80 transition group-hover:scale-105 flex items-center justify-center bg-white">
                    <img src="{{ asset('assets/images/logo/omzetly.png') }}" alt="Logo Omzetly.id"
                        class="h-full w-full object-contain">
                </div>
                <span class="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Omzetly<span
                        class="text-blue-600">.id</span></span>
            </a>

            <!-- Menu Desktop -->
            <nav aria-label="Navigasi utama"
                class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex lg:gap-8">
                <a href="#beranda" class="hover:text-blue-600 transition">Beranda</a>
                <a href="#tampilan" class="hover:text-blue-600 transition">Tampilan</a>
                <a href="#fitur" class="hover:text-blue-600 transition">Fitur</a>
                <a href="#alur" class="hover:text-blue-600 transition">Cara Kerja</a>
                <a href="#harga" class="hover:text-blue-600 transition">Harga</a>
            </nav>

            <!-- Action Desktop -->
            <div class="hidden items-center gap-3 md:flex">
                @auth
                    @php
                        $user = auth()->user();
                        $tenant = $user->tenant;
                    @endphp

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-rose-600">
                            Keluar
                        </button>
                    </form>

                    @if ($user->role === 'developer')
                        <a href="{{ route('developer.dashboard') }}"
                            class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Dashboard Developer
                        </a>
                    @elseif (!$user->hasVerifiedEmail())
                        <a href="{{ route('verification.notice') }}"
                            class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600">
                            Verifikasi OTP
                        </a>
                    @elseif ($tenant && $tenant->status_langganan === 'pending')
                        <a href="{{ $tenant->plan_id ? route('checkout', $tenant->plan_id) : route('landing.pricing') }}"
                            class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600">
                            Lanjutkan Pembayaran
                        </a>
                    @elseif ($user->role === 'user')
                        <a href="{{ route('main') }}"
                            class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Masuk Kasir
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                            class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                        class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-blue-600">Masuk</a>
                    <a href="{{ route('agen.register') }}"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Daftar Gratis
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Toggle -->
            <button id="menuBtn" type="button" aria-label="Buka menu navigasi" aria-expanded="false"
                aria-controls="mobileMenu"
                class="rounded-xl border border-slate-200 bg-white p-2.5 text-slate-700 focus:outline-none md:hidden">
                <svg id="icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
                <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Mobile Nav Menu -->
        <div id="mobileMenu"
            class="absolute inset-x-4 top-full mt-2 hidden rounded-2xl border border-slate-200 bg-white shadow-lg md:hidden sm:inset-x-6">
            <div class="flex flex-col gap-2 px-5 py-5 text-base font-semibold">
                <a href="#beranda"
                    class="rounded-xl px-4 py-3 text-slate-700 transition hover:bg-slate-50">Beranda</a>
                <a href="#tampilan" class="rounded-xl px-4 py-3 text-slate-700 transition hover:bg-slate-50">Tampilan
                    Aplikasi</a>
                <a href="#fitur" class="rounded-xl px-4 py-3 text-slate-700 transition hover:bg-slate-50">Fitur</a>
                <a href="#alur" class="rounded-xl px-4 py-3 text-slate-700 transition hover:bg-slate-50">Cara
                    Kerja</a>
                <a href="#harga" class="rounded-xl px-4 py-3 text-slate-700 transition hover:bg-slate-50">Harga</a>

                <!-- Action Mobile -->
                <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4">
                    @auth
                        @php
                            $user = auth()->user();
                            $tenant = $user->tenant;
                        @endphp

                        @if ($user->role === 'developer')
                            <a href="{{ route('developer.dashboard') }}"
                                class="rounded-xl bg-slate-900 py-3 text-center text-sm font-bold text-white">
                                Dashboard Developer
                            </a>
                        @elseif (!$user->hasVerifiedEmail())
                            <a href="{{ route('verification.notice') }}"
                                class="rounded-xl bg-amber-500 py-3 text-center text-sm font-bold text-white">
                                Verifikasi OTP
                            </a>
                        @elseif ($tenant && $tenant->status_langganan === 'pending')
                            <a href="{{ $tenant->plan_id ? route('checkout', $tenant->plan_id) : route('landing.pricing') }}"
                                class="rounded-xl bg-amber-500 py-3 text-center text-sm font-bold text-white">
                                Lanjutkan Pembayaran
                            </a>
                        @elseif ($user->role === 'user')
                            <a href="{{ route('main') }}"
                                class="rounded-xl bg-slate-900 py-3 text-center text-sm font-bold text-white">
                                Masuk Kasir
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                                class="rounded-xl bg-slate-900 py-3 text-center text-sm font-bold text-white">
                                Dashboard
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-rose-50 px-4 py-3 text-center text-sm font-bold text-rose-600">
                                Keluar Akun
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-xl bg-slate-100 px-4 py-3 text-center text-sm font-bold text-slate-800">Masuk
                            Akun</a>
                        <a href="{{ route('agen.register') }}"
                            class="rounded-xl bg-blue-600 py-3 text-center text-sm font-bold text-white">Daftar
                            Gratis 14 Hari</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section id="beranda"
        class="relative overflow-hidden bg-slate-50/70 border-b border-slate-200/80 pt-32 pb-20 md:pt-40 md:pb-28 lg:pt-44 lg:pb-32">
        <!-- Tekstur Grid Halus -->
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">

                <!-- KIRI: Teks & CTA -->
                <div class="lg:col-span-7">
                    <h1
                        class="max-w-3xl text-3xl sm:text-4xl md:text-5xl lg:text-[3.4rem] font-extrabold tracking-tight text-slate-950 leading-[1.15]">
                        Pembukuan Kas &amp; Mutasi <span class="text-blue-600">Agen BRILink</span> Tanpa Selisih
                    </h1>

                    <p
                        class="mt-5 sm:mt-6 max-w-2xl text-sm sm:text-base leading-relaxed sm:leading-8 text-slate-600 md:text-lg">
                        Catat transfer, tarik tunai, top up e-wallet, dan pulsa dalam satu alur. Saldo rekening, uang
                        laci kasir, potongan admin bank, hingga laba bersih tiap shift langsung terekap otomatis.
                    </p>

                    <div class="mt-8 sm:mt-10 flex flex-col items-stretch gap-3 sm:gap-4 sm:flex-row sm:items-center">
                        <a href="{{ route('agen.register') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-8 py-4 text-sm font-bold text-white shadow-sm transition-colors md:text-base">
                            Coba Gratis 14 Hari →
                        </a>
                        <a href="#tampilan"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-8 py-4 text-sm font-bold text-slate-700 transition-colors md:text-base">
                            Lihat Tampilan Aplikasi
                        </a>
                    </div>

                    <p class="mt-6 text-xs font-medium leading-relaxed text-slate-500 md:text-sm">
                        Tanpa kartu kredit &nbsp;·&nbsp; Buka dari HP atau laptop &nbsp;·&nbsp; Laporan tiap cabang
                        terpisah
                    </p>
                </div>

                <!-- KANAN: Ringkasan Kasir -->
                <div class="hidden sm:block lg:col-span-5">
                    <div class="rounded-3xl border border-slate-200/90 bg-white p-6 md:p-8 shadow-soft">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-white grid place-items-center overflow-hidden border border-slate-200/80">
                                    <img src="{{ asset('assets/images/logo/omzetly.png') }}" alt="Logo Omzetly.id"
                                        class="h-full w-full object-contain">
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">Rekap Shift Hari Ini</div>
                                    <div class="text-xs text-slate-500 font-medium">Shift Sore · Operator: Andi</div>
                                </div>
                            </div>
                            <span class="text-xs bg-slate-100 text-slate-700 px-3 py-1 rounded-full font-bold">Cabang
                                Utama</span>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div class="rounded-2xl border border-slate-200/70 bg-slate-50/80 p-5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-slate-500 font-medium">Sisa Saldo Rekening BRI</span>
                                    <span class="text-[11px] font-semibold text-blue-600">Utama</span>
                                </div>
                                <div class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">Rp 45.280.000
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="rounded-2xl border border-slate-200/70 bg-slate-50/80 p-4">
                                    <span class="text-xs text-slate-500 font-medium">Total Transaksi</span>
                                    <div class="text-lg font-bold text-slate-900 mt-1 tabular-nums">142 Tx</div>
                                </div>
                                <div class="rounded-2xl border border-emerald-200/70 bg-emerald-50/60 p-4">
                                    <span class="text-xs text-emerald-700 font-medium">Laba Bersih</span>
                                    <div class="text-lg font-bold text-emerald-700 mt-1 tabular-nums">+Rp 850.000
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-medium text-slate-500">
                            <span>Uang tunai laci: Rp 12.450.000</span>
                            <span class="text-emerald-600 font-bold">Tutup buku: Selisih Rp 0</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SUPPORTED PLATFORMS BAR -->
    <section class="overflow-hidden bg-slate-900 py-10 md:py-12 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-center text-center">
                <p class="text-xs text-slate-400 tracking-wide mb-6 font-medium">
                    Mendukung pencatatan mutasi untuk berbagai bank, e-wallet, dan server pulsa
                </p>

                <div class="marquee-wrapper relative w-full overflow-hidden py-1">
                    <div class="animate-marquee items-center">
                        <!-- Set 1 -->
                        <div class="flex items-center gap-8 sm:gap-10 md:gap-12 pr-8 sm:pr-10 md:pr-12 shrink-0">
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-blue-400">BRI</span>
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-yellow-400">Mandiri</span>
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-blue-500">BCA</span>
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-orange-500">BNI</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-sky-400">DANA</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-purple-400">OVO</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-emerald-400">GoPay</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-orange-400">ShopeePay</span>
                        </div>

                        <!-- Set 2 -->
                        <div class="flex items-center gap-8 sm:gap-10 md:gap-12 pr-8 sm:pr-10 md:pr-12 shrink-0"
                            aria-hidden="true">
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-blue-400">BRI</span>
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-yellow-400">Mandiri</span>
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-blue-500">BCA</span>
                            <span
                                class="text-xl md:text-2xl font-black italic tracking-tighter text-orange-500">BNI</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-sky-400">DANA</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-purple-400">OVO</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-emerald-400">GoPay</span>
                            <span class="text-xl md:text-2xl font-bold tracking-tight text-orange-400">ShopeePay</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SHOWCASE APLIKASI -->
    <section id="tampilan" class="overflow-hidden border-b border-slate-200 bg-slate-50 py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 md:text-4xl lg:text-5xl">
                Tampilan Kasir &amp; Laporan Pemilik
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed md:leading-8 text-slate-600 md:text-lg">
                Layar operator dibuat sederhana agar cepat saat melayani antrean, sementara pemilik punya ringkasan
                lengkap saldo dan laba semua cabang.
            </p>

            <!-- Navigasi Tab Showcase -->
            <div
                class="-mx-4 px-4 sm:mx-0 sm:px-0 no-scrollbar mt-10 flex items-center justify-start gap-3 overflow-x-auto pb-4 md:justify-center">
                <button onclick="switchTab('admin')" id="btn-admin"
                    class="tab-btn shrink-0 rounded-xl border border-transparent bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition-colors">
                    Dashboard Pemilik
                </button>
                <button onclick="switchTab('user')" id="btn-user"
                    class="tab-btn shrink-0 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-100">
                    Layar Kasir
                </button>
                <button onclick="switchTab('laba')" id="btn-laba"
                    class="tab-btn shrink-0 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-100">
                    Laporan Laba Rugi
                </button>
                <button onclick="switchTab('transaksi')" id="btn-transaksi"
                    class="tab-btn shrink-0 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-100">
                    Input Transaksi
                </button>
            </div>

            <!-- Kontainer Gambar -->
            <div class="mx-auto mt-6 md:mt-8 max-w-6xl">
                <!-- 1. Screenshot Dashboard Admin -->
                <div
                    class="tab-panel block overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-soft md:p-3">
                    <img id="img-admin" src="{{ asset('assets/images/dashAdmin.png') }}"
                        alt="Tampilan Dashboard Pemilik Omzetly.id"
                        class="tab-img aspect-[16/10] w-full rounded-xl bg-slate-50 object-contain object-top">
                </div>

                <!-- 2. Screenshot Dashboard User -->
                <div
                    class="tab-panel hidden overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-soft md:p-3">
                    <img id="img-user" src="{{ asset('assets/images/dashUser.png') }}"
                        alt="Tampilan Layar Kasir Omzetly.id"
                        class="tab-img aspect-[16/10] w-full rounded-xl bg-slate-50 object-contain object-top">
                </div>

                <!-- 3. Screenshot Laba Rugi -->
                <div
                    class="tab-panel hidden overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-soft md:p-3">
                    <img id="img-laba" src="{{ asset('assets/images/labarugi.png') }}"
                        alt="Tampilan Laporan Laba Rugi Omzetly.id"
                        class="tab-img aspect-[16/10] w-full rounded-xl bg-slate-50 object-contain object-top">
                </div>

                <!-- 4. Screenshot Input Transaksi -->
                <div
                    class="tab-panel hidden overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-soft md:p-3">
                    <img id="img-transaksi" src="{{ asset('assets/images/trxser.png') }}"
                        alt="Tampilan Input Transaksi Omzetly.id"
                        class="tab-img aspect-[16/10] w-full rounded-xl bg-slate-50 object-contain object-top">
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES (BENTO GRID LAYOUT) -->
    <section id="fitur" class="bg-white py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-12 max-w-2xl text-center md:mb-16">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 md:text-4xl lg:text-5xl">
                    Dirancang untuk Operasional Harian Konter
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed md:leading-8 text-slate-600 md:text-lg">
                    Kontrol cabang, akurasi potongan fee, dan rekonsiliasi tutup shift dalam satu aplikasi web.
                </p>
            </div>

            <!-- Bento Grid -->
            <div class="grid grid-cols-1 gap-5 sm:gap-6 md:grid-cols-3">

                <!-- Box Besar 1 (Span 2) -->
                <div
                    class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-8 md:p-10 md:col-span-2">
                    <div>
                        <span
                            class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">Multi-Cabang
                            &amp; Kasir</span>
                        <h3 class="mt-5 text-2xl font-bold leading-tight text-slate-900 md:text-3xl">Pantau Semua
                            Cabang dari Satu Akun</h3>
                        <p class="mt-4 max-w-lg text-sm sm:text-base leading-relaxed sm:leading-8 text-slate-600">
                            Setiap cabang memiliki pembukuan kas dan saldo rekening terpisah. Pemilik bisa mengecek
                            performa per outlet maupun rekap gabungan kapan saja tanpa menunggu laporan chat.</p>
                    </div>
                    <div
                        class="mt-8 flex flex-wrap items-center gap-4 sm:gap-6 border-t border-slate-200 pt-6 text-sm font-semibold text-slate-700">
                        <span class="flex items-center gap-1.5"><span class="text-blue-600">✓</span> Pembukuan per
                            Cabang</span>
                        <span class="flex items-center gap-1.5"><span class="text-blue-600">✓</span> Hak Akses per
                            Operator</span>
                    </div>
                </div>

                <!-- Box Kecil 2 -->
                <div
                    class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-8 md:p-10">
                    <div>
                        <div
                            class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5 md:mb-6 font-bold text-2xl">
                            ⚡</div>
                        <h3 class="text-xl font-bold text-slate-900 md:text-2xl">Pisahkan Modal &amp; Fee</h3>
                        <p class="mt-3 md:mt-4 text-sm sm:text-base leading-relaxed sm:leading-8 text-slate-600">
                            Potongan admin bank langsung dihitung terpisah dari biaya jasa pelanggan, sehingga angka
                            keuntungan bersih tidak tercampur dengan uang modal.</p>
                    </div>
                </div>

                <!-- Box Kecil 3 -->
                <div
                    class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-8 md:p-10">
                    <div>
                        <div
                            class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mb-5 md:mb-6 font-bold text-2xl">
                            📊</div>
                        <h3 class="text-xl font-bold text-slate-900 md:text-2xl">Tutup Shift Lebih Cepat</h3>
                        <p class="mt-3 md:mt-4 text-sm sm:text-base leading-relaxed sm:leading-8 text-slate-600">
                            Cocokkan saldo awal, mutasi harian, dan uang tunai fisik di laci saat pergantian shift
                            atau tutup toko malam hari.
                        </p>
                    </div>
                </div>

                <!-- Box Besar 4 (Span 2, Solid Slate-900) -->
                <div
                    class="flex flex-col justify-between rounded-3xl bg-slate-900 p-6 sm:p-8 md:p-10 text-white md:col-span-2">
                    <div>
                        <span
                            class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-1 text-xs font-bold text-blue-400">Berbasis
                            Web</span>
                        <h3 class="mt-5 text-2xl font-bold leading-tight md:text-3xl">Buka Lewat Browser HP atau Laptop
                        </h3>
                        <p class="mt-4 max-w-lg text-sm sm:text-base leading-relaxed sm:leading-8 text-slate-300">
                            Tidak perlu install aplikasi berat. Catatan tersimpan aman di server online sehingga tetap
                            utuh meski HP atau komputer konter berganti.</p>
                    </div>
                    <div
                        class="mt-8 flex flex-wrap items-center gap-4 sm:gap-6 border-t border-slate-800 pt-6 text-sm font-medium text-slate-300">
                        <span class="flex items-center gap-2">🔒 Ruang Data Terpisah</span>
                        <span class="flex items-center gap-2">☁️ Backup Rutin</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ALUR KERJA HARIAN -->
    <section id="alur" class="border-y border-slate-200 bg-slate-50 py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-12 text-center md:mb-16">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 md:text-4xl lg:text-5xl">
                    Alur Pencatatan dari Buka Sampai Tutup Konter
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed md:leading-8 text-slate-600 md:text-lg">
                    Tiga langkah sederhana yang membuat pergantian shift dan tutup buku malam jauh lebih cepat.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3 lg:gap-8">
                <!-- Langkah 1 -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-base mb-5">
                        1
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900">Input Saldo Awal Shift</h3>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                        Saat konter buka atau ganti shift, kasir memasukkan posisi saldo terakhir tiap rekening bank,
                        e-wallet, dan uang tunai yang ada di laci.
                    </p>
                </div>

                <!-- Langkah 2 -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-base mb-5">
                        2
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900">Catat Transaksi Pelanggan</h3>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                        Pilih jenis layanan (transfer, tarik tunai, top up, atau PPOB), masukkan nominal dan biaya
                        admin. Saldo bank dan kas laci otomatis menyesuaikan.
                    </p>
                </div>

                <!-- Langkah 3 -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-base mb-5">
                        3
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900">Cek Selisih &amp; Unduh Laporan</h3>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                        Saat tutup malam, bandingkan total kas sistem dengan fisik uang di laci. Rekap laba bersih
                        harian dan bulanan siap diunduh ke PDF atau Excel.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- PERBANDINGAN BUKU MANUAL VS OMZETLY -->
    <section id="tentang" class="bg-white py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight leading-tight text-slate-900 md:text-4xl">
                        Berhenti Menghitung Ulang Catatan Kertas Tiap Malam.
                    </h2>
                    <p class="mt-5 text-sm sm:text-base leading-relaxed md:leading-8 text-slate-600 md:text-lg">
                        Mencocokkan coretan buku kasir dengan mutasi m-banking sering memakan waktu dan rawan salah
                        hitung. Dengan Omzetly.id, setiap transaksi langsung tercatat rapi begitu selesai diproses.
                    </p>
                    <div class="mt-8 space-y-4 sm:space-y-5">
                        <div class="flex items-start gap-4">
                            <span
                                class="w-6 h-6 shrink-0 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold mt-1">✓</span>
                            <span class="font-semibold text-slate-800 text-sm sm:text-base">Mengurangi risiko selisih
                                uang laci dan salah catat nominal saat antrean ramai.</span>
                        </div>
                        <div class="flex items-start gap-4">
                            <span
                                class="w-6 h-6 shrink-0 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold mt-1">✓</span>
                            <span class="font-semibold text-slate-800 text-sm sm:text-base">Pemilik bisa mengecek omzet
                                dan sisa modal langsung tanpa menunggu rekap akhir hari.</span>
                        </div>
                    </div>
                </div>

                <!-- Ilustrasi Mutasi Riil -->
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 md:p-8">
                    <div class="mb-5 flex items-center justify-between border-b border-slate-200 pb-3">
                        <span class="text-sm font-bold text-slate-900">Contoh Mutasi Transaksi Cabang</span>
                        <span class="text-xs font-semibold text-slate-500">Otomatis Potong Admin</span>
                    </div>
                    <div class="space-y-3 sm:space-y-3.5">
                        <div
                            class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-4 text-xs sm:text-sm">
                            <div class="min-w-0 pr-3">
                                <div class="font-bold text-slate-800 truncate">Transfer BRI ke BNI · Rp 1.500.000</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Jasa Rp 10.000 · Admin Bank Rp 2.500
                                </div>
                            </div>
                            <span class="text-emerald-600 font-extrabold shrink-0 tabular-nums">+Rp 7.500</span>
                        </div>
                        <div
                            class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-4 text-xs sm:text-sm">
                            <div class="min-w-0 pr-3">
                                <div class="font-bold text-slate-800 truncate">Tarik Tunai Mandiri · Rp 800.000</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Jasa Rp 8.000 · Admin Bank Rp 0</div>
                            </div>
                            <span class="text-emerald-600 font-extrabold shrink-0 tabular-nums">+Rp 8.000</span>
                        </div>
                        <div
                            class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-4 text-xs sm:text-sm">
                            <div class="min-w-0 pr-3">
                                <div class="font-bold text-slate-800 truncate">Top Up DANA · Rp 350.000</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Jasa Rp 5.000 · Admin Bank Rp 1.000
                                </div>
                            </div>
                            <span class="text-emerald-600 font-extrabold shrink-0 tabular-nums">+Rp 4.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section id="harga" class="border-t border-slate-200 bg-slate-50 py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-16 max-w-2xl text-center md:mb-20">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 md:text-4xl lg:text-5xl">
                    Pilih Paket Sesuai Jumlah Cabang
                </h2>
                <p class="mt-4 text-sm sm:text-base leading-relaxed md:leading-8 text-slate-600 md:text-lg">
                    Mulai dari uji coba gratis 14 hari, lalu sesuaikan paket dengan jumlah cabang dan kasir Anda.
                </p>
            </div>

            @php
                $maxPlanPrice = $plans->max('harga');
                $gridColsClass = $plans->count() >= 3 ? 'max-w-6xl md:grid-cols-3' : 'max-w-5xl md:grid-cols-2';
            @endphp

            <div class="mx-auto grid grid-cols-1 items-stretch gap-10 {{ $gridColsClass }} md:gap-7 mt-4 md:mt-0">
                @forelse($plans as $plan)
                    @php
                        $isPopular = $plan->harga == $maxPlanPrice && $plan->harga > 0;
                        $features = $plan->display_features;
                        $durasiLabel = ($plan->durasi_hari ?? 30) == 30 ? '/ bln' : '/ ' . $plan->durasi_hari . ' hari';
                    @endphp

                    @if ($isPopular)
                        <!-- Paket Populer -->
                        <div
                            class="relative flex w-full flex-col rounded-3xl bg-slate-900 p-6 sm:p-8 text-white shadow-lg md:-translate-y-3 md:p-9">
                            <span
                                class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-600 px-5 py-1.5 text-[11px] font-bold uppercase tracking-wider whitespace-nowrap">
                                Paling Diminati
                            </span>
                            <div class="text-xl font-bold text-blue-400 mt-2">{{ $plan->nama_paket }}</div>

                            @if (!empty($plan->harga_normal) && $plan->harga_normal > $plan->harga)
                                <div class="mt-3 text-xs sm:text-sm font-medium text-slate-400 line-through">
                                    Rp {{ number_format($plan->harga_normal, 0, ',', '.') }}
                                </div>
                            @endif

                            <div
                                class="{{ !empty($plan->harga_normal) && $plan->harga_normal > $plan->harga ? 'mt-0.5' : 'mt-4' }} flex items-baseline gap-1.5">
                                <span class="text-3xl lg:text-4xl font-extrabold tracking-tight">
                                    Rp {{ number_format($plan->harga, 0, ',', '.') }}
                                </span>
                                <span class="text-sm font-medium text-slate-400">{{ $durasiLabel }}</span>
                            </div>

                            <p class="mt-4 text-sm leading-relaxed text-slate-300">
                                {{ $plan->deskripsi ?? 'Untuk agen dengan kebutuhan banyak cabang & laporan lengkap.' }}
                            </p>

                            <ul class="mt-7 flex-1 space-y-3.5 text-sm text-slate-200">
                                @foreach ($features as $fitur)
                                    <li class="flex items-start gap-3">
                                        <span class="text-blue-400 mt-0.5 font-bold shrink-0">✓</span>
                                        <span>{{ $fitur }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{ route('agen.register') }}"
                                class="mt-9 block w-full rounded-xl bg-blue-600 hover:bg-blue-500 py-4 text-center text-sm sm:text-base font-bold text-white transition-colors">
                                Pilih Paket Ini
                            </a>
                        </div>
                    @else
                        <!-- Paket Standar / Trial -->
                        <div
                            class="flex w-full flex-col rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 transition duration-300 hover:border-slate-300 md:p-9">
                            <div class="text-xl font-bold text-slate-900">{{ $plan->nama_paket }}</div>

                            @if (!empty($plan->harga_normal) && $plan->harga_normal > $plan->harga)
                                <div class="mt-3 text-xs sm:text-sm font-medium text-slate-400 line-through">
                                    Rp {{ number_format($plan->harga_normal, 0, ',', '.') }}
                                </div>
                            @endif

                            <div
                                class="{{ !empty($plan->harga_normal) && $plan->harga_normal > $plan->harga ? 'mt-0.5' : 'mt-4' }} flex items-baseline gap-1.5">
                                <span class="text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900">
                                    {{ $plan->harga == 0 ? 'Gratis' : 'Rp ' . number_format($plan->harga, 0, ',', '.') }}
                                </span>
                                <span class="text-sm font-medium text-slate-500">
                                    {{ $plan->harga == 0 ? '/ ' . ($plan->durasi_hari ?? 14) . ' hari' : $durasiLabel }}
                                </span>
                            </div>

                            <p class="mt-4 text-sm leading-relaxed text-slate-600">
                                {{ $plan->deskripsi ?? ($plan->harga == 0 ? 'Cocok untuk uji coba alur operasional agen Anda.' : 'Cocok untuk mengelola operasional harian outlet Anda.') }}
                            </p>

                            <ul class="mt-7 flex-1 space-y-3.5 text-sm font-medium text-slate-700">
                                @foreach ($features as $fitur)
                                    <li class="flex items-start gap-3">
                                        <span class="text-blue-600 mt-0.5 font-bold shrink-0">✓</span>
                                        <span>{{ $fitur }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{ route('agen.register') }}"
                                class="mt-9 block w-full rounded-xl bg-slate-900 hover:bg-slate-800 py-4 text-center text-sm sm:text-base font-bold text-white transition-colors">
                                {{ $plan->harga == 0 ? 'Coba Gratis Sekarang' : 'Mulai Sekarang' }}
                            </a>
                        </div>
                    @endif
                @empty
                    <p class="text-slate-500 text-center py-10 w-full text-lg col-span-full">Belum ada paket tersedia.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="border-t border-slate-200 bg-white py-20 md:py-28">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 md:mb-14 text-center">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Pertanyaan Umum</h2>
            </div>
            <div class="space-y-4 md:space-y-5">
                <details
                    class="group rounded-2xl border border-slate-200 bg-slate-50 p-6 transition-colors open:border-blue-300 open:bg-white md:p-7"
                    open>
                    <summary
                        class="flex cursor-pointer items-center justify-between font-bold text-slate-800 text-sm sm:text-base md:text-lg">
                        Apakah data transaksi toko saya aman dari akun lain?
                        <span
                            class="text-blue-600 font-mono group-open:rotate-45 transition-transform text-xl ml-4 shrink-0">+</span>
                    </summary>
                    <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">Ya. Setiap akun usaha dan
                        cabang memiliki ruang data terpisah sehingga tidak bisa dilihat pemilik lain. Anda juga bisa
                        membatasi menu apa saja yang boleh dibuka oleh kasir.</p>
                </details>
                <details
                    class="group rounded-2xl border border-slate-200 bg-slate-50 p-6 transition-colors open:border-blue-300 open:bg-white md:p-7">
                    <summary
                        class="flex cursor-pointer items-center justify-between font-bold text-slate-800 text-sm sm:text-base md:text-lg">
                        Bisakah dipakai lewat HP tanpa komputer?
                        <span
                            class="text-blue-600 font-mono group-open:rotate-45 transition-transform text-xl ml-4 shrink-0">+</span>
                    </summary>
                    <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">Bisa. Tampilan kasir maupun
                        laporan pemilik sudah disesuaikan untuk layar HP, tablet, maupun laptop.</p>
                </details>
                <details
                    class="group rounded-2xl border border-slate-200 bg-slate-50 p-6 transition-colors open:border-blue-300 open:bg-white md:p-7">
                    <summary
                        class="flex cursor-pointer items-center justify-between font-bold text-slate-800 text-sm sm:text-base md:text-lg">
                        Apakah saldo bank di Omzetly menarik dana dari rekening asli saya?
                        <span
                            class="text-blue-600 font-mono group-open:rotate-45 transition-transform text-xl ml-4 shrink-0">+</span>
                    </summary>
                    <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">Tidak. Omzetly hanya mencatat
                        mutasi pembukuan konter Anda dan tidak terhubung langsung dengan PIN atau m-banking Anda,
                        sehingga saldo rekening tetap aman.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 bg-slate-900 py-12 md:py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 border-b border-slate-800 pb-10 md:grid-cols-12 lg:gap-16">

                <!-- Sisi Kiri: Brand -->
                <div class="md:col-span-5 lg:col-span-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="h-10 w-10 md:h-12 md:w-12 rounded-xl overflow-hidden bg-white flex items-center justify-center">
                            <img src="{{ asset('assets/images/logo/omzetly.png') }}" alt="Logo Omzetly.id"
                                class="h-full w-full object-contain">
                        </div>
                        <span class="font-extrabold text-white text-xl md:text-2xl tracking-tight">Omzetly<span
                                class="text-blue-400">.id</span></span>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed md:leading-7 text-slate-400 md:text-base">
                        Aplikasi pencatatan transaksi, kontrol kas cabang, dan laporan laba bersih untuk agen
                        BRILink, konter pulsa, dan loket PPOB.
                    </p>
                </div>

                <!-- Sisi Kanan: Menu Kolom -->
                <div class="md:col-span-7 lg:col-span-6 grid grid-cols-2 sm:grid-cols-3 gap-8">
                    <div>
                        <h3
                            class="text-[11px] md:text-xs font-bold uppercase tracking-widest text-slate-500 mb-4 md:mb-5">
                            Navigasi</h3>
                        <ul class="space-y-3 md:space-y-3.5 text-sm md:text-base font-medium text-slate-300">
                            <li><a href="#beranda" class="hover:text-blue-400 transition">Beranda</a></li>
                            <li><a href="#tampilan" class="hover:text-blue-400 transition">Tampilan</a></li>
                            <li><a href="#fitur" class="hover:text-blue-400 transition">Fitur Utama</a></li>
                            <li><a href="#harga" class="hover:text-blue-400 transition">Harga Paket</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3
                            class="text-[11px] md:text-xs font-bold uppercase tracking-widest text-slate-500 mb-4 md:mb-5">
                            Akun</h3>
                        <ul class="space-y-3 md:space-y-3.5 text-sm md:text-base font-medium text-slate-300">
                            <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Masuk</a>
                            </li>
                            <li><a href="{{ route('agen.register') }}" class="hover:text-blue-400 transition">Daftar
                                    Baru</a></li>
                            <li><a href="#faq" class="hover:text-blue-400 transition">Tanya Jawab</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3
                            class="text-[11px] md:text-xs font-bold uppercase tracking-widest text-slate-500 mb-4 md:mb-5">
                            Ketentuan</h3>
                        <ul class="space-y-3 md:space-y-3.5 text-sm md:text-base font-medium text-slate-300">
                            <li><a href="{{ route('kebijakan-privasi') }}"
                                    class="hover:text-blue-400 transition">Kebijakan Privasi</a></li>
                            <li><a href="{{ route('syarat-ketentuan') }}"
                                    class="hover:text-blue-400 transition">Syarat &amp; Ketentuan</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah: Copyright -->
            <div
                class="mt-8 flex flex-col items-center justify-between gap-4 text-xs font-medium text-slate-400 md:text-sm sm:flex-row text-center sm:text-left">
                <p>&copy; 2026 Omzetly.id. Hak cipta dilindungi undang-undang.</p>
                <p class="text-slate-400">
                    Pembukuan Praktis untuk <span class="text-white font-semibold">Agen Keuangan Indonesia</span>
                </p>
            </div>
        </div>
    </footer>

    <script>
        function switchTab(tabId) {
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.add('hidden');
                panel.classList.remove('block');
            });

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-slate-900', 'text-white');
                btn.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
            });

            const selectedImg = document.getElementById('img-' + tabId);
            const selectedPanel = selectedImg.closest('.tab-panel');
            selectedPanel.classList.remove('hidden');
            selectedPanel.classList.add('block');

            const selectedBtn = document.getElementById('btn-' + tabId);
            selectedBtn.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
            selectedBtn.classList.add('bg-slate-900', 'text-white');
        }

        const nav = document.getElementById('nav');
        const navInner = document.getElementById('nav-inner');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                nav.classList.add('bg-white/95', 'backdrop-blur-md', 'border-b', 'border-slate-200');
                navInner.classList.remove('mt-3', 'sm:mt-4');
            } else {
                nav.classList.remove('bg-white/95', 'backdrop-blur-md', 'border-b', 'border-slate-200');
                navInner.classList.add('mt-3', 'sm:mt-4');
            }
        });

        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const iconMenu = document.getElementById('icon-menu');
        const iconClose = document.getElementById('icon-close');
        const mobileLinks = mobileMenu.querySelectorAll('a');

        function toggleMenu() {
            const isHidden = mobileMenu.classList.toggle('hidden');
            iconMenu.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', String(!isHidden));
        }

        menuBtn.addEventListener('click', toggleMenu);

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (!mobileMenu.classList.contains('hidden')) {
                    toggleMenu();
                }
            });
        });
    </script>
</body>


</html>
