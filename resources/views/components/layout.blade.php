<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gedung Pusat Kota</title>
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <style>
        /* Custom styles if needed, but keeping it minimal */
        body {
            font-family: 'Inter', sans-serif;
            /* Clean font */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.25s ease-out;
        }
    </style>
</head>

<body class="min-h-screen overflow-x-hidden text-black bg-white">
    <!-- Navbar transparan di atas gambar -->
    <header id="mainHeader"
        class="fixed top-0 left-0 right-0 z-[30] flex items-center justify-end px-6 py-4 transition-all duration-500 md:px-12
    {{ request()->is('/') ? '' : 'bg-white/70 backdrop-blur-lg shadow-sm border-b border-white/20 py-3' }}">




        <div class="flex items-center gap-6 ">

            <nav id="navMenu"
                class="hidden px-6 py-2 space-x-8 transition-all duration-500 border rounded-full md:flex items-center
            {{ request()->is('/') ? 'text-white bg-white/10 border-white/20 backdrop-blur-md' : 'text-slate-600 bg-slate-100/50 border-slate-200 backdrop-blur-md' }}">

                @php
                $isHome = request()->is('/');
                $prefix = $isHome ? '' : url('/');
                @endphp

                <a href="{{ $prefix }}#home" class="text-sm font-semibold transition-colors hover:text-emerald-500">Beranda</a>
                <a href="{{ $prefix }}#about" class="text-sm font-semibold transition-colors hover:text-emerald-500">Profil</a>
                <a href="{{ $prefix }}#post" class="text-sm font-semibold transition-colors hover:text-emerald-500">Berita</a>
                <a href="{{ $prefix }}#struktur" class="text-sm font-semibold transition-colors hover:text-emerald-500">Struktur</a>
                <a href="{{ $prefix }}#galery" class="text-sm font-semibold transition-colors hover:text-emerald-500">Galeri</a>
                <a href="{{ $prefix }}#contact" class="text-sm font-semibold transition-colors hover:text-emerald-500">Kontak</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="/pengumuman"
                    class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full
                {{ request()->is('/') ? 'text-white bg-white/10 border-white/10 hover:bg-emerald-600' : 'text-slate-600 bg-slate-200/50 border-slate-300 hover:bg-emerald-500 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                </a>

                @auth
                <a href="/dashboard" class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full {{ request()->is('/') ? 'text-white bg-white/10 border-white/10 hover:bg-blue-600' : 'text-slate-600 bg-slate-200/50 border-slate-300 hover:bg-blue-600 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                </a>
                <form action="/logout" method="post" class="m-0">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full {{ request()->is('/') ? 'text-white bg-white/10 border-white/10 hover:bg-red-600' : 'text-slate-600 bg-slate-200/50 border-slate-300 hover:bg-red-600 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                    </button>
                </form>
                @else
                <a href="/login" class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full {{ request()->is('/') ? 'text-white bg-white/10 border-white/10 hover:bg-white hover:text-black' : 'text-slate-600 bg-slate-200/50 border-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </a>
                @endauth

                <button id="menuBtn" class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full md:hidden {{ request()->is('/') ? 'text-white bg-white/10 border-white/20 hover:bg-emerald-600' : 'text-slate-600 bg-slate-200/50 border-slate-300 hover:bg-emerald-600 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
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
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>'
                            ],
                            [
                            'label' => 'Profil Desa',
                            'link' => '/#about',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>'
                            ],
                            [
                            'label' => 'Berita Terbaru',
                            'link' => '/#post',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H5.625A2.25 2.25 0 013.375 18V6.125c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125V7.5z" />
                            </svg>'
                            ],
                            [
                            'label' => 'Struktur Organisasi',
                            'link' => '/#struktur',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>'
                            ],
                            [
                            'label' => 'Galeri Foto',
                            'link' => '/#galery',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>'
                            ],
                            [
                            'label' => 'Kontak Kami',
                            'link' => '/#contact',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>'
                            ],
                            ];
                            @endphp

                            @foreach($menus as $item)
                            <a href="{{ $item['link'] }}" class="flex items-center gap-4 px-4 py-3 transition-all text-slate-600 hover:text-emerald-600">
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
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="px-6 py-12 text-gray-300 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 md:px-12">
        <div class="grid max-w-6xl grid-cols-1 gap-10 pb-10 mx-auto border-b border-gray-700 md:grid-cols-3">

            <!-- Kolom 1: Profil -->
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
                    <li><a href="/#home" class="transition hover:text-red-500">Beranda</a></li>
                    <li><a href="/#about" class="transition hover:text-red-500">Profil</a></li>
                    <li><a href="/#post" class="transition hover:text-red-500">Berita & Informasi</a></li>
                    <li><a href="/#struktur" class="transition hover:text-red-500">Struktur Organisasi</a></li>
                    <li><a href="/#galery" class="transition hover:text-red-500">Galery</a></li>
                    <li><a href="/#contact" class="transition hover:text-red-500">Contact</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak & Sosmed -->
            <div data-aos="fade-up" data-aos-delay="300">
                <h4 class="mb-4 text-xl font-semibold text-white">Hubungi Kami</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><span class="font-medium text-gray-300">Alamat:</span> Jl. Seroja, Gang Jeruk, Kelurahan Tonja
                        Denpasar Utara, Bali 80239</li>
                    <li><span class="font-medium text-gray-300">Telepon:</span> +62 21 1234 5678</li>
                    <li><span class="font-medium text-gray-300">Email:</span> info@gedungpusatkota.com</li>
                </ul>

                <div class="flex justify-start mt-5 space-x-4">
                    <a href="#" class="p-3 transition bg-gray-700 rounded-full hover:bg-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M22.46 6c-.77.35-1.6.58-2.46.69a4.27 4.27 0 001.88-2.36 8.54 8.54 0 01-2.7 1.03 4.25 4.25 0 00-7.24 3.88A12.06 12.06 0 013 4.79a4.23 4.23 0 001.32 5.67 4.2 4.2 0 01-1.92-.53v.05a4.25 4.25 0 003.41 4.17 4.27 4.27 0 01-1.91.07 4.25 4.25 0 003.96 2.94A8.53 8.53 0 012 19.54 12.05 12.05 0 008.29 21c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.35-.02-.53A8.18 8.18 0 0022.46 6z" />
                        </svg>
                    </a>
                    <a href="#" class="p-3 transition bg-gray-700 rounded-full hover:bg-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.99 3.66 9.12 8.44 9.88v-6.99H8.1v-2.89h2.34V9.79c0-2.32 1.38-3.6 3.5-3.6.7 0 1.8.12 2.26.24v2.5h-1.27c-1.25 0-1.65.78-1.65 1.58v1.88h2.83l-.45 2.89h-2.38v6.99C18.34 21.12 22 16.99 22 12z" />
                        </svg>
                    </a>
                    <a href="#" class="p-3 transition bg-gray-700 rounded-full hover:bg-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-.25a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5z" />
                        </svg>

                    </a>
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

    <script>
        const modal = document.getElementById('pengumumanModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalAuthor = document.getElementById('modalAuthor');
        const modalDate = document.getElementById('modalDate');
        const modalBody = document.getElementById('modalBody');

        function openPengumuman(el) {
            modalTitle.innerText = el.dataset.title;
            modalAuthor.innerText = '✍️ ' + el.dataset.author;
            modalDate.innerText = '📅 ' + el.dataset.date;
            modalBody.innerHTML = el.dataset.body.replace(/\n/g, '<br>');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closePengumuman() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closePengumuman();
        });
    </script>

    <script>
        const modal2 = document.getElementById('postModal');
        const modalTitle2 = document.getElementById('modalTitle2');
        const modalAuthor2 = document.getElementById('modalAuthor2');
        const modalDate2 = document.getElementById('modalDate2');
        const modalBody2 = document.getElementById('modalBody2');

        function openPost(el) {
            modalTitle2.innerText = el.dataset.title;
            modalAuthor2.innerText = '✍️ ' + el.dataset.author;
            modalDate2.innerText = '📅 ' + el.dataset.date;
            modalBody2.innerHTML = el.dataset.body.replace(/\n/g, '<br>');

            modal2.classList.remove('hidden');
            modal2.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closePost() {
            modal2.classList.add('hidden');
            modal2.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closePost();
        });
    </script>
</body>

</html>