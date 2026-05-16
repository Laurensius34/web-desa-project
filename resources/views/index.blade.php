<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Indah</title>
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <style>
    /* Custom styles if needed, but keeping it minimal */
    body {
        font-family: 'Inter', sans-serif;
        /* Clean font */
    }


    /* Styling Bullet Pagination */
    .swiper-pagination-bullet {
        background: white !important;
        opacity: 0.4 !important;
        width: 6px !important;
        height: 6px !important;
        transition: all 0.3s ease;
    }

    .swiper-pagination-bullet-active {
        opacity: 1 !important;
        width: 20px !important;
        border-radius: 4px !important;
        background: #ef4444 !important;
        /* warna merah-600 */
    }

    @media (min-width: 768px) {
        .swiper-pagination-bullet {
            width: 10px !important;
            height: 4px !important;
        }

        .swiper-pagination-bullet-active {
            width: 35px !important;
        }
    }

    /* Memastikan teks tidak pecah di layar sangat kecil */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .maps-wrapper iframe {
        width: 100% !important;
        height: 100% !important;
        border: 0 !important;
        border-radius: 1rem;
    }

    /* --- DESKTOP STYLES (STRUKTUR POHON) --- */
    @media (min-width: 768px) {
        .tree-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 80px 40px;
            position: relative;
        }

        .main-stem {
            position: absolute;
            top: 160px;
            bottom: 222px;
            width: 2px;
            background: #cbd5e1;
            border-radius: 2px;
            z-index: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .level-group {
            display: flex;
            justify-content: center;
            position: relative;
            margin-top: 90px;
            width: 100%;
        }

        /* Garis Horizontal L2 (2 orang) */
        .line-l2::before {
            content: "";
            position: absolute;
            top: -45px;
            left: calc(50% - 267px);
            right: calc(50% - 267px);
            height: 2px;
            background: #cbd5e1;
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Garis Horizontal L3 (3 orang) */
        .line-l3::before {
            content: "";
            position: absolute;
            top: -45px;
            left: calc(50% - 349px);
            right: calc(50% - 349px);
            height: 2px;
            background: #cbd5e1;
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .v-connector {
            position: absolute;
            z-index: -1;
            top: -45px;
            left: 50%;
            width: 2px;
            height: 45px;
            background: linear-gradient(to bottom, #cbd5e1, #94a3b8);
            border-radius: 2px;
            transform: translateX(-50%);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    }

    /* --- MOBILE STYLES (TIMELINE SATU KOLOM) --- */
    @media (max-width: 767px) {
        .tree-container {
            padding: 60px 20px;
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        /* Garis vertikal tunggal di kiri */
        .main-stem {
            position: absolute;
            left: 45px;
            top: 60px;
            bottom: 60px;
            width: 3px;
            background: linear-gradient(to bottom, #cbd5e1, #94a3b8);
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Paksa semua group jadi satu kolom */
        .level-group,
        .flex-row {
            flex-direction: column !important;
            margin-top: 0 !important;
            gap: 40px !important;
            width: 100% !important;
        }

        .node-card {
            margin-left: 60px;
            width: calc(100% - 70px) !important;
        }

        /* Titik indikator di setiap baris */
        .v-connector {
            position: absolute;
            left: -27px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            background: linear-gradient(135deg, #cbd5e1, #94a3b8);
            border: 3px solid white;
            border-radius: 50%;
            z-index: 10;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .line-l2::before,
        .line-l3::before {
            display: none;
        }
    }

    .node-card {
        background: linear-gradient(135deg, white 0%, #f1f5f9 100%);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .node-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 40px rgba(80, 200, 120, 0.15);
    }

    .avatar {
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .node-card:hover .avatar {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        transform: scale(1.05);
    }

    /* Animasi fade-in untuk elemen */
    .level {
        animation: fadeInUp 0.8s ease-out;
    }

    .level-group {
        animation: fadeInUp 1s ease-out 0.2s both;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body class="min-h-screen overflow-x-hidden text-black bg-white">


    <!-- Hero Section -->
    <section id="home" class="relative flex items-center justify-center h-screen overflow-hidden">
        <div class="absolute inset-0 z-0 overflow-hidden">
            @if ($home?->hero_image)
            <img id="parallax-bg" src="{{ asset('storage/' . $home->hero_image) }}" alt="hero image"
                class="object-cover w-full h-[130%] absolute top-0 left-0 will-change-transform">
            @else
            <img id="parallax-bg" src="img/hero.jpg" alt="hero image"
                class="object-cover w-full h-[130%] absolute top-0 left-0 will-change-transform">
            @endif
            <div class="absolute inset-0 bg-black/40"></div>
        </div>

        <header id="mainHeader"
            class="fixed top-0 left-0 right-0 z-[50] flex items-center justify-between px-6 py-4 transition-all duration-500 md:px-12 overflow-x-hidden">

            <a href="#home" class="flex items-center gap-2 group">
                <div id="logoContainer"
                    class="w-10 h-10 overflow-hidden transition-transform border-2 rounded-full shadow-inner border-white/30 bg-white/10 backdrop-blur-sm group-hover:scale-105">
                    <img src="{{ $home?->logo_image ? asset('storage/' . $home->logo_image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                        alt="logo desa" class="object-cover w-full h-full">
                </div>
            </a>

            <div class="flex items-center space-x-4">
                <nav id="navMenu"
                    class="hidden px-6 py-2 space-x-8 text-white transition-all duration-500 border rounded-full md:flex bg-white/10 backdrop-blur-md border-white/20">
                    <a href="#home"
                        class="text-sm font-semibold transition-colors nav-link hover:text-emerald-400">Beranda</a>
                    <a href="#about"
                        class="text-sm font-semibold transition-colors nav-link hover:text-emerald-400">Profil</a>
                    <a href="#post"
                        class="text-sm font-semibold transition-colors nav-link hover:text-emerald-400">Berita</a>
                    <a href="#struktur"
                        class="text-sm font-semibold transition-colors nav-link hover:text-emerald-400">Struktur
                        Organisasi</a>
                    <a href="#galery"
                        class="text-sm font-semibold transition-colors nav-link hover:text-emerald-400">Galeri</a>
                    <a href="#contact"
                        class="text-sm font-semibold transition-colors nav-link hover:text-emerald-400">Kontak</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="/pengumuman" id="notifBtn"
                        class="flex items-center justify-center w-10 h-10 text-white transition-all duration-300 border rounded-full icon-container bg-white/10 border-white/10 hover:bg-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </a>

                    @auth
                    <a href="/dashboard" id="authBtn"
                        class="flex items-center justify-center w-10 h-10 text-white transition-all duration-300 border rounded-full icon-container bg-white/10 border-white/10 hover:bg-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                    </a>

                    <form action="/logout" method="post">
                        @csrf
                        <button type="submit" class="flex items-center gap-3">
                            <div class="items-center hidden gap-3 text-sm text-gray-600 cursor-pointer md:flex">
                                <div
                                    class="flex items-center justify-center w-10 h-10 text-white transition-all duration-300 border rounded-full icon-container bg-white/10 border-white/10 hover:bg-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                    </svg>
                                </div>
                            </div>
                        </button>
                    </form>

                    @else
                    <a href="/login" id="authBtn"
                        class="flex items-center justify-center w-10 h-10 text-white transition-all duration-300 border rounded-full icon-container bg-white/10 border-white/10 hover:bg-white hover:text-black">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                    @endauth

                    <button id="menuBtn"
                        class="flex items-center justify-center w-10 h-10 text-white transition-all duration-300 border rounded-full bg-white/10 border-white/20 md:hidden hover:bg-emerald-600 active:scale-90">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div id="mobileOverlay"
                        class="fixed inset-0 z-[60] invisible opacity-0 bg-slate-900/40 backdrop-blur-md transition-all duration-500 ease-in-out md:hidden">
                    </div>

                    <aside id="mobileSidebar"
                        class="fixed top-0 left-0 z-[70] h-screen w-[300px] bg-white/90 backdrop-blur-2xl shadow-2xl transform -translate-x-full transition-all duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] md:hidden border-r border-white/20">

                        <div class="flex flex-col h-full">
                            <div class="flex items-center justify-between p-6 mb-2">
                                <div class="flex flex-col">
                                    <span class="text-xs font-black tracking-widest uppercase text-emerald-600">Menu
                                        Navigasi</span>
                                    <span class="text-xl italic font-bold text-slate-800">Desa Digital</span>
                                </div>
                                <button id="closeMobile"
                                    class="flex items-center justify-center w-10 h-10 transition-all rounded-full text-slate-400 bg-slate-100 hover:bg-red-50 hover:text-red-500 active:scale-90">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
                                @php
                                $menus = [
                                [
                                'label' => 'Beranda',
                                'link' => '/#home',
                                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>'
                                ],
                                [
                                'label' => 'Profil Desa',
                                'link' => '/#about',
                                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                                </svg>'
                                ],
                                [
                                'label' => 'Berita Terbaru',
                                'link' => '/#post',
                                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H5.625A2.25 2.25 0 013.375 18V6.125c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125V7.5z" />
                                </svg>'
                                ],
                                [
                                'label' => 'Struktur Organisasi',
                                'link' => '/#struktur',
                                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>'
                                ],
                                [
                                'label' => 'Galeri Foto',
                                'link' => '/#galery',
                                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>'
                                ],
                                [
                                'label' => 'Kontak Kami',
                                'link' => '/#contact',
                                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>'
                                ],
                                ];
                                @endphp

                                @foreach($menus as $item)
                                <a href="{{ $item['link'] }}"
                                    class="flex items-center gap-4 px-4 py-3 transition-all text-slate-600 hover:text-emerald-600">
                                    <span class="text-emerald-500">
                                        {!! $item['icon'] !!}
                                    </span>
                                    <span class="font-semibold">{{ $item['label'] }}</span>
                                </a>
                                @endforeach
                            </nav>

                            <div class="p-6 mt-auto">
                                @auth
                                <a href="/dashboard"
                                    class="flex items-center justify-center w-full py-4 space-x-2 font-bold text-white transition-all bg-blue-600 shadow-xl rounded-2xl shadow-blue-200 active:scale-95">
                                    <i class="fas fa-th-large"></i>
                                    <span>Panel Dashboard</span>
                                </a>
                                @else
                                <a href="/login"
                                    class="flex items-center justify-center w-full py-4 space-x-2 font-bold text-white transition-all shadow-xl bg-emerald-600 rounded-2xl shadow-emerald-200 active:scale-95">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Login Admin</span>
                                </a>
                                @endauth
                            </div>
                        </div>
                    </aside>

                </div>
        </header>

        <div class="relative z-10 px-4 text-center text-white" data-aos="fade-up">
            <div class="max-w-4xl mx-auto">
                <div class="flex justify-center mb-8">
                    <div class="relative group">
                        <div
                            class="absolute transition duration-1000 rounded-full opacity-25 -inset-1 bg-gradient-to-r from-emerald-600 to-orange-600 blur group-hover:opacity-50">
                        </div>
                        <div
                            class="relative w-24 h-24 overflow-hidden border-4 rounded-full md:w-32 md:h-32 border-white/20 bg-white/10 backdrop-blur-md">
                            <img src="{{ $home?->logo_image ? asset('storage/' . $home->logo_image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                                alt="logo" class="object-cover w-full h-full">
                        </div>
                    </div>
                </div>

                <h1 class="mb-4 text-4xl font-black tracking-tight md:text-7xl drop-shadow-2xl">
                    {{ $home->hero_title }}
                </h1>
                <p class="max-w-2xl mx-auto mb-10 text-lg font-light opacity-80 md:text-xl">
                    {{ $home->hero_subtitle }}
                </p>

                <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <!-- Button utama -->
                    <a href="#maps" class="px-6 py-2.5 text-sm font-semibold text-white
                       transition-all duration-300 rounded-full shadow-lg
                       bg-white/20 backdrop-blur-md
                       hover:bg-white/30 hover:scale-105
                       sm:px-8 sm:py-3 sm:text-base md:text-lg">
                        Kunjungi Desa
                    </a>

                    <!-- Button secondary -->
                    <a href="#contact" class="px-6 py-2.5 text-sm font-semibold
                       transition-all duration-300 border rounded-full shadow-lg
                       border-white/60 text-white/90
                       hover:bg-white hover:text-black hover:scale-105
                       sm:px-8 sm:py-3 sm:text-base md:text-lg">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="relative z-30 px-6 mx-auto -mt-16 max-w-7xl">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

            <div class="group p-8 bg-white/80 backdrop-blur-xl border border-white shadow-md rounded-[2rem] hover:bg-white transition-all duration-300 shadow-emerald-600"
                data-aos="fade-up" data-aos-delay="100">
                <div
                    class="flex items-center justify-center w-12 h-12 mb-6 text-blue-600 transition-transform bg-blue-100 rounded-2xl group-hover:scale-110 ">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                <h4 class="mb-1 text-xs font-bold tracking-widest uppercase text-slate-400">Populasi</h4>
                <div class="text-3xl font-bold leading-none tracking-tight text-slate-900">
                    {{ number_format($totalPenduduk) }}
                </div>
                <div class="mt-4 flex items-center text-[10px] text-green-600 font-bold uppercase">
                    <span class="flex w-2 h-2 mr-2 bg-green-500 rounded-full animate-pulse"></span> Terverifikasi
                </div>
            </div>

            <div class="group p-8 bg-white/80 backdrop-blur-xl border border-white shadow-md shadow-emerald-600 rounded-[2rem] hover:bg-white transition-all duration-300"
                data-aos="fade-up" data-aos-delay="200">
                <div
                    class="flex items-center justify-center w-12 h-12 mb-6 text-orange-600 transition-transform bg-orange-100 rounded-2xl group-hover:scale-110">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                    </svg>
                </div>
                <h4 class="mb-1 text-xs font-bold tracking-widest uppercase text-slate-400">Luas Wilayah</h4>
                <div class="text-3xl font-bold leading-none tracking-tight text-slate-900">
                    {{ number_format($home->luas_wilayah, 0, ',', '.') }} <span
                        class="ml-1 text-sm font-medium text-slate-400">Ha</span>
                </div>
                <div class="mt-4 text-[10px] text-slate-400 font-bold uppercase">Luas Geografis Desa</div>
            </div>
            <div class="group p-6 bg-white/80 backdrop-blur-xl border border-white shadow-md shadow-emerald-600 rounded-[2rem] hover:bg-white transition-all duration-300"
                data-aos="fade-up" data-aos-delay="300">
                <h4 class="flex items-center gap-2 mb-4 text-[10px] font-bold tracking-widest uppercase text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Gender
                </h4>
                <div class="h-32"> <canvas id="genderChart"></canvas>
                </div>
            </div>

            <div class="group p-6 bg-white/80 backdrop-blur-xl border border-white shadow-md shadow-emerald-600 rounded-[2rem] hover:bg-white transition-all duration-300"
                data-aos="fade-up" data-aos-delay="400">
                <h4 class="flex items-center gap-2 mb-4 text-[10px] font-bold tracking-widest uppercase text-slate-400">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                    Usia
                </h4>
                <div class="h-32"> <canvas id="ageChart"></canvas>
                </div>
            </div>

        </div>
    </section>

    <!-- about -->
    <section id="about" class="relative px-6 py-12 overflow-hidden bg-white md:px-12">
        <div class="absolute top-0 left-0 w-full h-1 bg-slate-100"></div>

        <div class="relative max-w-6xl mx-auto">
            {{-- Header Section --}}
            <div class="mb-20 text-center" data-aos="fade-up">
                <span class="text-xs font-bold tracking-[0.4em] text-slate-400 uppercase">Profil Instansi</span>
                <h2 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">Profil & Tata Nilai
                    Desa</h2>
                <div class="w-12 h-1 mx-auto mt-6 bg-blue-700"></div>
            </div>

            {{-- Row 1: Foto & Deskripsi --}}
            <div class="grid grid-cols-1 gap-12 mb-16 lg:grid-cols-2 lg:items-center">
                <div class="relative" data-aos="fade-right">
                    <div class="overflow-hidden shadow-2xl rounded-xl">
                        @if ($home?->about_image)
                        <img src="{{ asset('storage/' . $home->about_image) }}" alt="Foto Desa"
                            class="object-cover w-full h-80 md:h-[400px] transition-transform duration-700 hover:scale-105">
                        @else
                        <img src="{{ asset('img/hero.jpg') }}" alt="Foto Desa"
                            class="object-cover w-full h-80 md:h-[400px]">
                        @endif
                    </div>
                    {{-- Decorative Element --}}
                    <div class="absolute w-32 h-32 rounded-full -bottom-6 -right-6 bg-blue-50 -z-10"></div>
                </div>

                <div class="space-y-6" data-aos="fade-left">
                    <h3 class="text-3xl font-bold text-slate-900">Selayang Pandang</h3>

                    <div class="relative group">
                        <div class="pr-4 overflow-y-auto text-justify max-h-[250px] md:max-h-[300px] custom-scrollbar">
                            <p class="text-lg leading-relaxed text-slate-600">
                                {{ $home->about_text ?? 'Deskripsi mengenai sejarah, letak geografis, dan gambaran umum desa Anda akan ditampilkan di bagian ini sebagai informasi awal bagi pengunjung.' }}
                            </p>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-8 pointer-events-none bg-gradient-to-t from-white/50 to-transparent">
                        </div>
                    </div>

                    {{-- Quick Stats Row --}}
                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-100 ">
                        <div class="text-center rounded-md shadow-md shadow-emerald-600">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Populasi</p>
                            <p class="text-xl font-bold text-slate-800">{{ number_format($totalPenduduk) }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Jiwa</p>
                        </div>
                        <div class="text-center rounded-md shadow-md shadow-emerald-600">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Laki-Laki</p>
                            <p class="text-xl font-bold text-slate-800">
                                {{ number_format(($genderData['L'] / max($totalPenduduk, 1)) * 100, 1) }}%
                            </p>
                        </div>
                        <div class="text-center rounded-md shadow-md shadow-emerald-600">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Perempuan</p>
                            <p class="text-xl font-bold text-slate-800">
                                {{ number_format(($genderData['P'] / max($totalPenduduk, 1)) * 100, 1) }}%
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Visi & Misi Sejajar (Formal Grid) --}}
            <div class="grid grid-cols-1 gap-8 mt-24 lg:grid-cols-2">
                {{-- Box Visi --}}
                <div class="p-10 border shadow-md bg-slate-50 border-slate-200 rounded-xl shadow-emerald-600"
                    data-aos="fade-up">
                    <div class="flex items-center mb-8">
                        <h3 class="text-2xl font-bold tracking-tight text-slate-900">Visi Desa</h3>
                    </div>

                    @if($content && $content->visi)
                    <blockquote
                        class="pl-6 text-xl italic font-medium leading-relaxed border-l-4 border-blue-800 text-slate-700">
                        "{{ $content->visi }}"
                    </blockquote>
                    @else
                    <p class="italic text-slate-400">Visi belum dikonfigurasi.</p>
                    @endif
                </div>

                {{-- Box Misi --}}
                <div class="p-10 border shadow-md shadow-emerald-600 bg-slate-50 border-slate-200 rounded-xl "
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-8">
                        <h3 class="text-2xl font-bold tracking-tight text-slate-900">Misi Strategis</h3>
                    </div>

                    <div
                        class="prose prose-slate max-w-none
                    prose-p:text-slate-600 prose-p:text-base
                    prose-li:text-slate-600 prose-li:text-base prose-li:mb-3
                    prose-ul:list-none prose-ul:pl-0
                    prose-li:flex prose-li:items-start prose-li:gap-3
                    prose-li:before:content-['•'] prose-li:before:text-emerald-700 prose-li:before:font-black prose-li:before:text-xl">
                        @if($content && $content->misi)
                        {!! $content->misi !!}
                        @else
                        <p class="italic text-slate-400">Misi belum dikonfigurasi.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Footer Section Quote --}}
            <div class="pt-8 mt-20 text-center border-t border-slate-100" data-aos="fade-up">
                <p class="font-serif text-lg italic text-slate-500">"Mewujudkan Tata Kelola Desa yang Transparan dan
                    Akuntabel"</p>
            </div>
        </div>
    </section>

    <!-- berita -->
    <section id="post" class="px-6 py-12 bg-white md:px-12">
        <div class="max-w-6xl mx-auto">
            {{-- HEADER --}}
            <div class="flex flex-col justify-between gap-6 mb-12 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <span class="text-xs font-bold tracking-widest uppercase text-emerald-600">Update Terkini</span>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 md:text-4xl">Berita & <span
                            class="text-emerald-600">Informasi</span></h2>
                </div>
                <div class="flex items-center">
                    <a href="/posts"
                        class="text-sm font-bold transition-colors text-slate-400 hover:text-emerald-600">Lihat
                        Semua Berita →</a>
                </div>
            </div>

            {{-- GRID UTAMA --}}
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">

                {{-- 1. HERO POST (Order 1 di Mobile & Desktop) --}}
                @if ($postHero)
                <div class="order-1 lg:col-span-8 group" data-aos="fade-right">
                    <div
                        class="relative overflow-hidden transition-all duration-500 bg-white border shadow-lg shadow-emerald-300 border-slate-100 rounded-3xl hover:shadow-xl hover:shadow-emerald-400">
                        <div class="relative overflow-hidden aspect-video">
                            <img src="{{ $postHero->image ? asset('storage/' . $postHero->image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                                class="object-cover w-full h-full transition-transform duration-700 group-hover:scale-105"
                                alt="{{ $postHero->title }}">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent">
                            </div>
                            <div class="absolute bottom-6 left-6 right-6">
                                <span
                                    class="px-3 py-1 text-[10px] font-black text-white bg-emerald-600 rounded-lg uppercase tracking-widest">Headline</span>
                                <h3 class="mt-3 text-2xl font-bold leading-tight text-white md:text-3xl">
                                    {{ $postHero->title }}
                                </h3>
                            </div>
                        </div>
                        <div class="p-8">
                            <p class="mb-6 leading-relaxed text-slate-600 line-clamp-2">{!!
                                strip_tags($postHero->excerpt) !!}</p>
                            <a href="/post/{{ $postHero->slug }}"
                                class="inline-flex items-center gap-2 text-sm font-bold text-emerald-600 group">
                                Baca Selengkapnya <span class="transition-transform group-hover:translate-x-1">→</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                {{-- 2. PENGUMUMAN (Order 3 di Mobile agar di paling bawah, Order 2 di Desktop agar tetap di samping Hero) --}}
                <div class="order-3 lg:order-2 lg:col-span-4" data-aos="fade-left">
                    <div class="flex flex-col h-full">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Pengumuman</h3>
                            <span
                                class="px-2 py-1 text-[9px] font-bold text-emerald-600 bg-emerald-50 rounded-md uppercase">Terbaru</span>
                        </div>

                        <div class="space-y-4">
                            @forelse ($pengumumanGrid->take(4) as $item)
                            <div
                                class="relative p-5 transition-all duration-300 border bg-slate-50 border-slate-100 rounded-2xl group hover:bg-white hover:border-emerald-200 hover:shadow-md hover:shadow-emerald-300">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex flex-col items-center justify-center px-3 py-2 bg-white border border-slate-200 rounded-xl group-hover:border-emerald-100">
                                        <span
                                            class="text-xs font-black text-slate-900">{{ $item->created_at->format('d') }}</span>
                                        <span
                                            class="text-[9px] font-bold uppercase text-emerald-600">{{ $item->created_at->format('M') }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4
                                            class="text-sm font-bold leading-snug transition-colors text-slate-800 group-hover:text-emerald-600 line-clamp-2">
                                            <a href="/detailPengumuman/{{ $item->slug }}">{{ $item->title }}</a>
                                        </h4>
                                        <p class="mt-1 text-[11px] text-slate-400">
                                            {{ $item->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                <a href="/detailPengumuman/{{ $item->slug }}" class="absolute inset-0"></a>
                            </div>
                            @empty
                            <div class="p-8 text-center border-2 border-dashed border-slate-100 rounded-2xl">
                                <p class="text-xs italic text-slate-400">Tidak ada pengumuman</p>
                            </div>
                            @endforelse
                        </div>

                        <a href="/pengumuman"
                            class="flex items-center justify-center w-full py-3 mt-6 text-xs font-bold transition-all border border-slate-200 rounded-xl text-slate-500 hover:bg-slate-900 hover:text-white hover:border-slate-900">
                            Lihat Semua Pengumuman
                        </a>
                    </div>
                </div>

                {{-- 3. GRID POST BAWAH (Order 2 di Mobile agar setelah Hero, lg:col-span-12 di Desktop agar memenuhi lebar) --}}
                <div class="order-2 lg:order-3 lg:col-span-12">
                    <div class="grid grid-cols-1 gap-8 pt-12 border-t border-slate-100 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($postGrid as $post)
                        <div class="flex flex-col px-4 py-4 bg-white shadow-md group shadow-emerald-200 rounded-2xl"
                            data-aos="fade-up">
                            <div class="relative mb-4 overflow-hidden rounded-md aspect-video ">
                                <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                                    class="object-cover w-full h-full transition-transform duration-700 group-hover:scale-105"
                                    alt="{{ $post->title }}">
                                <a href="/post/{{ $post->slug }}" class="absolute inset-0"></a>
                            </div>
                            <div class="flex items-center gap-2 mb-2">
                                <span
                                    class="text-[10px] font-bold text-emerald-600 uppercase tracking-tighter bg-emerald-50 px-2 py-0.5 rounded">Berita</span>
                                <span
                                    class="text-[10px] font-medium text-slate-400">{{ $post->created_at->format('d M, Y') }}</span>
                            </div>
                            <h4
                                class="text-lg font-bold leading-snug transition-colors text-slate-800 group-hover:text-emerald-600 line-clamp-2">
                                <a href="/post/{{ $post->slug }}">{{ $post->title }}</a>
                            </h4>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div> {{-- End Grid Utama --}}
        </div>
    </section>

    <!-- Struktur organisasi -->
    <section id="struktur" class="relative py-16 md:py-20 bg-slate-50">
        {{-- Header Section --}}
        <div class="mb-16 text-center" data-aos="fade-up">
            <span
                class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black tracking-[0.3em] text-emerald-600 bg-emerald-50 rounded-full uppercase">Susunan
                Pemerintahan desa</span>
            <h2 class="text-4xl font-black tracking-tight text-slate-900 md:text-5xl">Struktur <span
                    class="text-emerald-600">Organisasi</span></h2>
            <div class="w-12 h-1.5 mx-auto mt-6 bg-emerald-600 rounded-full"></div>
        </div>
        <div class="tree-container">
            <div class="main-stem"></div>
            @foreach($kepala as $k)
            <div class="level" data-aos="fade-up">
                <div
                    class="node-card flex items-center p-6 pr-10 rounded-2xl shadow-md shadow-emerald-300 w-full md:w-[420px] relative hover-shadow-emerald-400">
                    <div class="v-connector md:hidden"></div>
                    <div
                        class="flex-shrink-0 w-20 h-20 overflow-hidden border-4 border-white rounded-full shadow-lg avatar bg-slate-200">
                        <img src="{{ asset('storage/' . $k->image) }}" class="object-cover object-top w-full h-full">
                    </div>
                    <div class="ml-6 text-left">
                        <h3 class="text-lg font-extrabold uppercase text-slate-800">{{ $k->nama }}</h3>
                        <p class="mt-2 text-sm font-bold uppercase text-emerald-600">{{ $k->jabatan }}</p>
                        <p class="mt-2 text-xs text-slate-500">{{ $k->deskripsi }}</p>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="level-group line-l2">
                <div class="flex flex-row gap-8 md:gap-48">
                    @foreach($petinggi as $p)
                    <div class="node-card flex items-center p-4 pr-8 rounded-2xl border-l-6 {{ $loop->first ? 'border-emerald-500' : 'border-emerald-500' }} w-full md:w-[340px] relative shadow-md shadow-emerald-400"
                        data-aos="fade-up">
                        <!-- <div class="v-connector"></div> -->
                        <div
                            class="flex-shrink-0 w-16 h-16 overflow-hidden border-white rounded-full shadow-md avatar bg-slate-100 border-3">
                            <img src="{{ asset('storage/' . $p->image) }}" class="object-cover w-full h-full">
                        </div>
                        <div class="ml-5 text-left">
                            <h3 class="text-base font-bold text-slate-800">{{ $p->nama }}</h3>
                            <p
                                class="text-xs font-bold {{ $loop->first ? 'text-cyan-600' : 'text-emerald-600' }} uppercase mt-2">
                                {{ $p->jabatan }}
                            </p>
                            <p class="mt-2 text-xs text-slate-500">{{ $p->deskripsi }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="level-group line-l3">
                <div class="flex flex-col items-center gap-6">

                    @foreach($staf->chunk(3) as $row)
                    <div class="flex flex-row justify-center gap-6 md:gap-12">

                        @foreach($row as $s)
                        <div class="node-card flex items-center p-4 pr-8 rounded-2xl border-t-6 border-l-6 md:border-l-0 border-emerald-500 w-full md:w-[300px] relative shadow-md shadow-emerald-400"
                            data-aos="fade-up">

                            <!-- <div class="v-connector"></div> -->

                            <div
                                class="flex-shrink-0 overflow-hidden border-white rounded-full shadow-sm avatar w-14 h-14 bg-slate-100 border-3">
                                <img src="{{ asset('storage/' . $s->image) }}" class="object-cover w-full h-full">
                            </div>

                            <div class="ml-4 text-left">
                                <h3 class="text-sm font-bold text-slate-800">{{ $s->nama }}</h3>
                                <p class="mt-2 text-xs font-bold text-indigo-500 uppercase">{{ $s->jabatan }}</p>
                                <p class="mt-2 text-xs text-slate-500">{{ $s->deskripsi }}</p>
                            </div>

                        </div>
                        @endforeach

                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

    <!-- Galery -->
    <section id="galery" class="relative px-3 py-6 md:px-4 md:py-4 bg-slate-50 scroll-mt-10">

        {{-- Header Section --}}
        <div data-aos="fade-up">
            <div class="text-center mb-14">
                <h2 class="text-4xl font-black tracking-tight text-slate-900 md:text-5xl">Galery <span
                        class="text-emerald-600">Kami</span></h2>
            </div>
            <div
                class="max-w-6xl mx-auto overflow-hidden rounded-[1.5rem] md:rounded-[2.5rem] shadow-2xl shadow-slate-200 border border-white">
                <div class="swiper myHeroSwiper h-[320px] md:h-[550px] sm:h-[400px] w-full group">
                    <div class="swiper-wrapper">
                        @foreach($galeries as $g)
                        <div class="relative overflow-hidden swiper-slide">
                            <a href="{{ asset('storage/' . $g->image) }}" data-fancybox="gallery"
                                data-caption="{{ $g->title }}" class="block w-full h-full cursor-zoom-in">

                                <img src="{{ asset('storage/' . $g->image) }}"
                                    class="absolute inset-0 w-full h-full object-cover transform scale-110 transition-transform duration-[15s] ease-linear"
                                    alt="{{ $g->title }}">

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/30 to-transparent">
                                </div>
                            </a>

                            <div
                                class="absolute inset-0 flex flex-col items-center justify-end p-4 text-center pointer-events-none md:justify-center md:p-12">
                                <div
                                    class="max-w-3xl mb-4 transition-all duration-1000 ease-out translate-y-8 opacity-0 md:mb-0 hero-content">
                                    <span
                                        class="inline-block px-3 py-1 mb-4 text-[9px] md:text-[10px] font-black tracking-[0.3em] text-white border border-white/20 rounded-full uppercase bg-white/10 backdrop-blur-sm">
                                        Berita & Event
                                    </span>

                                    <h2
                                        class="mb-3 text-lg font-black leading-tight tracking-tight text-white md:text-5xl lg:text-6xl md:mb-6">
                                        {{ $g->title }}
                                    </h2>

                                    <p
                                        class="max-w-xl mx-auto mb-6 text-[11px] md:text-lg font-medium text-slate-200 line-clamp-2 md:line-clamp-3">
                                        {{ $g->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div
                        class="hidden md:flex swiper-button-next !text-white !w-12 !h-12 after:!text-sm bg-white/10 hover:bg-emerald-600 backdrop-blur-md rounded-xl opacity-0 group-hover:opacity-100 transition-all duration-500 mr-4 border border-white/20">
                    </div>
                    <div
                        class="hidden md:flex swiper-button-prev !text-white !w-12 !h-12 after:!text-sm bg-white/10 hover:bg-emerald-600 backdrop-blur-md rounded-xl opacity-0 group-hover:opacity-100 transition-all duration-500 ml-4 border border-white/20">
                    </div>

                    <div class="swiper-pagination !bottom-4"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="contact" class="relative py-24 bg-gradient-to-br from-slate-50 to-slate-100">
        <div class="relative max-w-6xl px-6 mx-auto md:px-8">

            {{-- Header Section --}}
            <div class="mb-16 text-center" data-aos="fade-up">
                <span
                    class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black tracking-[0.3em] text-emerald-600 bg-emerald-50 rounded-full uppercase shadow-md">Hubungi
                    Kami</span>
                <h2 class="text-4xl font-black tracking-tight text-slate-900 md:text-5xl">
                    Jalin Komunikasi <span class="text-emerald-600">Dekat</span></h2>
                <div
                    class="w-16 h-2 mx-auto mt-6 rounded-full shadow-lg bg-gradient-to-r from-emerald-600 to-emerald-500">
                </div>
            </div>

            <div class="grid items-stretch grid-cols-1 gap-8 lg:grid-cols-5">

                <div class="lg:col-span-2" data-aos="fade-right">
                    <div
                        class="flex flex-col h-full p-8 bg-white border border-slate-200 rounded-[2.5rem] shadow-xl hover:shadow-2xl transition-shadow duration-300">
                        <h3 class="mb-10 text-2xl font-black text-slate-900">
                            Informasi <br><span class="text-emerald-600">Kantor Desa</span></h3>

                        <div class="space-y-10">
                            <div class="flex items-start gap-5 group">
                                <div
                                    class="flex items-center justify-center transition-all w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl shrink-0 group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-emerald-600 group-hover:shadow-xl group-hover:shadow-emerald-300 group-hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="transition-colors w-7 h-7 text-slate-600 group-hover:text-white"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black tracking-widest uppercase text-slate-900 mb-1">
                                        Alamat Kantor</h4>
                                    <p class="text-sm font-bold leading-relaxed text-slate-900">
                                        {{ $home->address ?? 'Alamat belum diatur' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-5 group">
                                <div
                                    class="flex items-center justify-center transition-all w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl shrink-0 group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-emerald-600 group-hover:shadow-xl group-hover:shadow-emerald-300 group-hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="transition-colors w-7 h-7 text-slate-600 group-hover:text-white"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black tracking-widest uppercase text-slate-900 mb-1">
                                        Kontak Hotline</h4>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ $home->contact ?? 'Telepon belum diatur' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-5 group">
                                <div
                                    class="flex items-center justify-center transition-all w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl shrink-0 group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-emerald-600 group-hover:shadow-xl group-hover:shadow-emerald-300 group-hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="transition-colors w-7 h-7 text-slate-600 group-hover:text-white"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black tracking-widest uppercase text-slate-900 mb-1">
                                        Email Resmi</h4>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ $home->email ?? 'Email belum diatur' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-8 mt-auto border-t border-slate-200">
                            <h4 class="text-[10px] font-black tracking-widest uppercase text-slate-900 mb-4">Media
                                Sosial Resmi</h4>
                            <div class="flex flex-wrap gap-3">
                                @if($home->instagram_link)
                                <a href="{{ $home->instagram_link ?? '#' }}" target="_blank"
                                    class="flex items-center justify-center w-12 h-12 transition-all bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl text-slate-600 hover:bg-gradient-to-br hover:from-emerald-500 hover:to-emerald-600 hover:text-white hover:shadow-xl hover:shadow-emerald-300 hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                </a>
                                @endif

                                @if($home->facebook_link)
                                <a href="{{ $home->facebook_link ?? '#' }}" target="_blank"
                                    class="flex items-center justify-center w-12 h-12 transition-all bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl text-slate-600 hover:bg-gradient-to-br hover:from-emerald-500 hover:to-emerald-600 hover:text-white hover:shadow-xl hover:shadow-emerald-300 hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                        </path>
                                    </svg>
                                </a>
                                @endif

                                @if($home->twitter_link)
                                <a href="{{ $home->twitter_link ?? '#' }}" target="_blank"
                                    class="flex items-center justify-center w-12 h-12 transition-all bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl text-slate-600 hover:bg-gradient-to-br hover:from-emerald-500 hover:to-emerald-600 hover:text-white hover:shadow-xl hover:shadow-emerald-300 hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z">
                                        </path>
                                    </svg>
                                </a>
                                @endif

                                @if($home->tiktok_link)
                                <a href="{{ $home->tiktok_link ?? '#' }}" target="_blank"
                                    class="flex items-center justify-center w-12 h-12 transition-all bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl text-slate-600 hover:bg-gradient-to-br hover:from-emerald-500 hover:to-emerald-600 hover:text-white hover:shadow-xl hover:shadow-emerald-300 hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3" data-aos="fade-left">
                    <div
                        class="h-full p-8 bg-white border border-slate-200 rounded-[2.5rem] shadow-xl hover:shadow-2xl transition-shadow duration-300 md:p-12">
                        <h3 class="mb-8 text-2xl font-black text-slate-900">
                            Sampaikan <span class="text-emerald-600">Pesan Anda Disini</span></h3>

                        <form action="#" class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black tracking-widest uppercase text-slate-900 ml-1">Nama
                                    Lengkap</label>
                                <input type="text" placeholder="Masukkan nama Anda"
                                    class="w-full px-5 py-4 text-sm transition-all border-2 outline-none bg-slate-50 rounded-2xl border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:shadow-lg text-slate-900">
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-black tracking-widest uppercase text-slate-900 ml-1">Alamat
                                    Email</label>
                                <input type="email" placeholder="email@contoh.com"
                                    class="w-full px-5 py-4 text-sm transition-all border-2 outline-none bg-slate-50 rounded-2xl border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:shadow-lg text-slate-900">
                            </div>

                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[10px] font-black tracking-widest uppercase text-slate-900 ml-1">Isi
                                    Pesan / Aspirasi</label>
                                <textarea placeholder="Tuliskan pesan Anda di sini..." rows="4"
                                    class="w-full px-5 py-4 text-sm transition-all border-2 outline-none resize-none bg-slate-50 rounded-2xl border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:shadow-lg text-slate-900"></textarea>
                            </div>

                            <div class="md:col-span-2">
                                <button type="submit"
                                    class="flex items-center justify-center w-full gap-3 py-5 mt-4 text-xs font-black tracking-[0.2em] text-white uppercase transition-all duration-300 bg-gradient-to-r from-emerald-600 to-emerald-500 rounded-2xl shadow-xl shadow-emerald-300 hover:shadow-2xl hover:shadow-emerald-400 hover:-translate-y-1 hover:scale-105">
                                    Kirim Pesan Sekarang
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Peta -->
    <section id="maps" class="px-4 py-16 md:px-8 bg-slate-50">
        <div class="max-w-6xl mx-auto">
            <h2 class="mb-12 text-3xl font-bold text-center text-emerald-600 md:text-4xl" data-aos="fade-up">
                Lokasi Kami
            </h2>

            {{-- Container Utama: Kita hilangkan p-2 di mobile agar map benar-benar mepet ke pinggir rounded --}}
            <div class="relative p-0 overflow-hidden bg-white border border-gray-100 shadow-xl rounded-3xl md:p-4"
                data-aos="zoom-in">

                <div
                    class="relative w-full overflow-hidden bg-slate-100 rounded-2xl min-h-[350px] h-[400px] md:h-[500px] isolate">
                    @if ($home && $home->google_maps_iframe)

                    {{-- Style khusus untuk memaksa iframe Full --}}
                    <style>
                    .maps-wrapper iframe {
                        width: 100% !important;
                        height: 100% !important;
                        border: 0;
                    }
                    </style>

                    <div class="w-full h-full maps-wrapper">
                        {!! $home->google_maps_iframe !!}
                    </div>

                    @else
                    <div class="flex flex-col items-center justify-center h-full py-20 text-slate-400">
                        <svg class="w-16 h-16 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <p class="text-sm italic">Peta lokasi belum tersedia.</p>
                    </div>
                    @endif
                </div>

                {{-- Info Alamat (Mobile & Desktop) --}}
                @if($home && $home->address)
                {{-- Di mobile jadi bar di bawah map, di desktop jadi floating card --}}
                <div
                    class="relative w-full px-6 py-5 bg-white md:absolute md:max-w-sm md:shadow-2xl md:rounded-2xl md:bottom-10 md:left-10 md:bg-white/90 md:backdrop-blur-md md:border md:border-white/50">
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg bg-emerald-100 shrink-0">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="mb-1 text-[10px] font-black tracking-widest uppercase text-emerald-600">Alamat
                                Kantor</h4>
                            <p class="text-sm font-bold leading-relaxed text-gray-800">
                                {{ $home->address }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="px-6 py-12 text-gray-300 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 md:px-12">
        <div class="grid max-w-6xl grid-cols-1 gap-10 pb-10 mx-auto border-b border-gray-700 md:grid-cols-3">

            <!-- Kolom 1: Tentang -->
            <div data-aos="fade-up" data-aos-delay="100">
                <h3 class="mb-4 text-2xl font-bold text-white">Desa Indah</h3>
                <p class="leading-relaxed text-gray-400">
                    lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam,quidem.

                </p>
            </div>

            <!-- Kolom 2: Navigasi -->
            <div data-aos="fade-up" data-aos-delay="200">
                <h4 class="mb-4 text-xl font-semibold text-white">Navigasi</h4>
                <ul class="space-y-3">
                    <li><a href="#home" class="transition hover:text-emerald-500">Beranda</a></li>
                    <li><a href="#about" class="transition hover:text-emerald-500">Profil</a></li>
                    <li><a href="#post" class="transition hover:text-emerald-500">Berita & Informasi</a></li>
                    <li><a href="#struktur" class="transition hover:text-emerald-500">Struktur Organisasi</a></li>
                    <li><a href="#galery" class="transition hover:text-emerald-500">Galery</a></li>
                    <li><a href="#contact" class="transition hover:text-emerald-500">Contact</a></li>
            </div>

            <!-- Kolom 3: Kontak & Sosmed -->
            <div data-aos="fade-up" data-aos-delay="300">
                <h4 class="mb-4 text-xl font-semibold text-white">Hubungi Kami</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><span class="font-medium text-gray-300">Alamat:</span>
                        {{ $home->address ?? 'Alamat belum diatur' }}
                    </li>
                    <li><span class="font-medium text-gray-300">Telepon:</span>
                        {{ $home->contact ?? 'Telepon belum diatur' }}
                    </li>
                    <li><span class="font-medium text-gray-300">Email:</span> {{ $home->email ?? 'Email belum diatur' }}
                    </li>
                </ul>

                <div class="flex justify-start mt-5 space-x-4">
                    @if ($home->twitter_link)
                    <a href="{{ $home->twitter_link ?? '#' }}" target="_blank"
                        class="p-3 transition bg-gray-700 rounded-full hover:bg-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M22.46 6c-.77.35-1.6.58-2.46.69a4.27 4.27 0 001.88-2.36 8.54 8.54 0 01-2.7 1.03 4.25 4.25 0 00-7.24 3.88A12.06 12.06 0 013 4.79a4.23 4.23 0 001.32 5.67 4.2 4.2 0 01-1.92-.53v.05a4.25 4.25 0 003.41 4.17 4.27 4.27 0 01-1.91.07 4.25 4.25 0 003.96 2.94A8.53 8.53 0 012 19.54 12.05 12.05 0 008.29 21c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.35-.02-.53A8.18 8.18 0 0022.46 6z" />
                        </svg>
                    </a>
                    @endif

                    @if($home->facebook_link)
                    <a href="{{ $home->facebook_link ?? '#' }}" target="_blank"
                        class="p-3 transition bg-gray-700 rounded-full hover:bg-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.99 3.66 9.12 8.44 9.88v-6.99H8.1v-2.89h2.34V9.79c0-2.32 1.38-3.6 3.5-3.6.7 0 1.8.12 2.26.24v2.5h-1.27c-1.25 0-1.65.78-1.65 1.58v1.88h2.83l-.45 2.89h-2.38v6.99C18.34 21.12 22 16.99 22 12z" />
                        </svg>
                    </a>
                    @endif

                    @if($home->instagram_link)
                    <a href="{{ $home->instagram_link ?? '#' }}" target="_blank"
                        class="p-3 transition bg-gray-700 rounded-full hover:bg-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-.25a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5z" />
                        </svg>

                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="mt-10 text-sm text-center text-gray-500">
            &copy; 2025 LOREM IPSUM. All rights reserved.
        </div>
    </footer>

    <!-- Initialize AOS -->
    <script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: false
    });

    // --- Dynamic Navbar Logic ---
    window.addEventListener('scroll', () => {
        const header = document.getElementById('mainHeader');
        const navMenu = document.getElementById('navMenu');
        const navLinks = document.querySelectorAll('.nav-link');
        const iconContainers = document.querySelectorAll('.icon-container');
        const menuBtn = document.getElementById('menuBtn');
        const logoCont = document.getElementById('logoContainer');

        if (window.scrollY > 50) {
            header.classList.add('bg-white/80', 'backdrop-blur-xl', 'shadow-sm', 'py-3');
            header.classList.remove('py-4');

            navMenu.classList.replace('text-white', 'text-slate-700');
            navMenu.classList.replace('bg-white/10', 'bg-slate-900/5');
            navMenu.classList.replace('border-white/20', 'border-slate-200');

            iconContainers.forEach(el => {
                el.classList.replace('text-white', 'text-slate-700');
                el.classList.replace('bg-white/10', 'bg-slate-900/5');
                el.classList.replace('border-white/10', 'border-slate-200');
            });

            menuBtn.classList.replace('text-white', 'text-slate-700');
            menuBtn.classList.replace('bg-white/10', 'bg-slate-900/5');
            menuBtn.classList.replace('border-white/10', 'border-slate-200');

            logoCont.classList.replace('border-white/30', 'border-slate-200');
        } else {
            header.classList.remove('bg-white/80', 'backdrop-blur-xl', 'shadow-sm', 'py-3');
            header.classList.add('py-4');

            navMenu.classList.replace('text-slate-700', 'text-white');
            navMenu.classList.replace('bg-slate-900/5', 'bg-white/10');
            navMenu.classList.replace('border-slate-200', 'border-white/20');

            iconContainers.forEach(el => {
                el.classList.replace('text-slate-700', 'text-white');
                el.classList.replace('bg-slate-900/5', 'bg-white/10');
                el.classList.replace('border-slate-200', 'border-white/10');
            });

            menuBtn.classList.replace('text-slate-700', 'text-white');
            menuBtn.classList.replace('bg-slate-900/5', 'bg-white/10');
            menuBtn.classList.replace('border-slate-200', 'border-white/10');

            logoCont.classList.replace('border-slate-200', 'border-white/30');
        }
        AOS.refresh();
    });

    // --- Sidebar Fungsional ---
    const menuBtn = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('closeMobile');
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.getElementById('mobileOverlay');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    function toggleMenu() {
        // Toggle Sidebar position
        sidebar.classList.toggle('-translate-x-full');

        // Toggle Overlay visibility & blur
        overlay.classList.toggle('invisible');
        overlay.classList.toggle('opacity-0');

        // Prevent body scroll when menu is open
        document.body.classList.toggle('overflow-hidden');
    }

    menuBtn.addEventListener('click', toggleMenu);
    closeBtn.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);

    // Close menu when a link is clicked
    mobileLinks.forEach(link => {
        link.addEventListener('click', toggleMenu);
    });

    // --- Smooth Scroll ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const ageValues = @json(array_values($ageData ?? []));
        const ageLabels = @json(array_keys($ageData ?? []));

        // Pastikan hanya angka yang masuk ke sini
        const lakiLaki = Number(@json($genderData['L'] ?? 0));
        const perempuan = Number(@json($genderData['P'] ?? 0));

        // Cek di console browser (F12) untuk memastikan data masuk
        console.log("Data Usia:", ageValues);
        console.log("Data Gender:", {
            lakiLaki,
            perempuan
        });

        // --- 2. KONFIGURASI TOOLTIP ---
        const customTooltip = {
            backgroundColor: '#1e293b',
            padding: 12,
            cornerRadius: 10,
            callbacks: {
                label: function(context) {
                    let label = context.dataset.label || '';
                    let value = context.raw; // Gunakan context.raw agar lebih simpel
                    if (label) {
                        label += ': ';
                    }
                    return label + value + ' Orang';
                }
            }
        };

        // --- 3. CHART USIA ---
        const ctxUsia = document.getElementById('ageChart');
        if (ctxUsia && ageValues.length > 0) {
            new Chart(ctxUsia, {
                type: 'bar',
                data: {
                    labels: ageLabels.map(l => l.toString().toUpperCase()),
                    datasets: [{
                        label: 'Jumlah ',
                        data: ageValues,
                        backgroundColor: '#059669',
                        borderRadius: 6,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: customTooltip
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // --- 4. CHART GENDER ---
        const ctxGender = document.getElementById('genderChart');
        if (ctxGender) {
            new Chart(ctxGender, {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [lakiLaki, perempuan],
                        backgroundColor: ['#0f172a', '#059669'],
                        borderWidth: 4,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true
                            }
                        },
                        tooltip: customTooltip
                    }
                }
            });
        }
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const swiper = new Swiper('.myHeroSwiper', {
            loop: true,
            speed: 1000,
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            on: {
                init: function() {
                    animateHeroContent(this);
                },
                slideChangeTransitionStart: function() {
                    animateHeroContent(this);
                }
            }
        });

        function animateHeroContent(sw) {
            // Reset all slides
            document.querySelectorAll('.hero-content').forEach(el => {
                el.classList.add('opacity-0', 'translate-y-8');
            });
            // Animate active slide
            const activeSlide = sw.slides[sw.activeIndex];
            const content = activeSlide.querySelector('.hero-content');
            if (content) {
                setTimeout(() => {
                    content.classList.remove('opacity-0', 'translate-y-8');
                }, 200);
            }
        }
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Swiper
        const swiper = new Swiper('.myHeroSwiper', {
            loop: true,
            speed: 1000,
            autoplay: {
                delay: 6000,
                disableOnInteraction: true, // Berhenti autoplay saat user klik gambar (Fancybox)
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            on: {
                init: function() {
                    animateHeroContent(this);
                },
                slideChangeTransitionStart: function() {
                    animateHeroContent(this);
                }
            }
        });

        function animateHeroContent(sw) {
            document.querySelectorAll('.hero-content').forEach(el => {
                el.classList.add('opacity-0', 'translate-y-8');
            });
            const activeSlide = sw.slides[sw.activeIndex];
            const content = activeSlide.querySelector('.hero-content');
            if (content) {
                setTimeout(() => {
                    content.classList.remove('opacity-0', 'translate-y-8');
                }, 200);
            }
        }

        // Inisialisasi Fancybox
        Fancybox.bind("[data-fancybox]", {
            // Opsi tambahan jika diperlukan
            on: {
                reveal: (fancybox, slide) => {
                    swiper.autoplay.stop(); // Stop swiper saat foto dibuka
                },
                destroy: () => {
                    swiper.autoplay.start(); // Jalan lagi saat ditutup
                }
            }
        });
    });
    </script>

    <script>
    const parallaxBg = document.getElementById('parallax-bg');
    let scrolled = 0;
    let targetScroll = 0;

    // Fungsi untuk memperhalus pergerakan (Lerp)
    function smoothParallax() {
        // targetScroll adalah posisi scroll saat ini
        targetScroll = window.pageYOffset;

        // Rumus Lerp: current + (target - current) * ease
        // 0.1 adalah tingkat kehalusan (makin kecil makin lambat/halus)
        scrolled += (targetScroll - scrolled) * 0.1;

        if (parallaxBg) {
            // gerakkan gambar 30% dari kecepatan scroll
            // Menggunakan translate3d untuk mengaktifkan akselerasi GPU
            const yPos = (scrolled * 0.3);
            parallaxBg.style.transform = `translate3d(0, ${yPos}px, 0)`;
        }

        // Jalankan terus setiap frame
        requestAnimationFrame(smoothParallax);
    }

    // Mulai animasi
    requestAnimationFrame(smoothParallax);

    // Tambahan: Efek Glassmorphism pada Navbar saat scroll
    const header = document.getElementById('mainHeader');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('bg-white/70', 'backdrop-blur-xl', 'shadow-lg', 'py-3');
            header.style.borderBottom = "1px solid rgba(255,255,255,0.1)";
        } else {
            header.classList.remove('bg-white/70', 'backdrop-blur-xl', 'shadow-lg', 'py-3');
            header.style.borderBottom = "none";
        }
    });
    </script>
</body>

</html>
