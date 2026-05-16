<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Dashboard Admin - Gedung Pusat Kota</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>


    <style>
    body {
        font-family: 'Inter', sans-serif;
        scroll-behavior: smooth;
        -webkit-font-smoothing: antialiased;
    }

    /* 1. Custom Minimalist Scrollbar */
    ::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }

    /* 2. Sidebar Transition Engine */
    .sidebar-transition {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* 3. Glassmorphism Effect for Header */
    .glass-header {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    /* 4. Active Navigation Indicator */
    .nav-active {
        background: linear-gradient(to right, #d1fae5, #ffffff);
        border-right: 4px solid #059669;
        color: #059669 !important;
    }

    .nav-active svg {
        color: #059669 !important;
    }

    /* 5. Trix Editor Refined (Clean White Version) */
    /* Menyesuaikan dengan dashboard putih agar tidak 'nabrak' */
    trix-editor {
        background-color: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        padding: 1rem !important;
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        min-height: 300px;
    }

    /* Styling Toolbar Trix agar lebih Modern */
    .trix-toolbar {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0 !important;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        padding: 0.5rem !important;
    }

    .trix-toolbar .trix-button-group {
        border-color: #e2e8f0 !important;
        background-color: white !important;
        margin-bottom: 0 !important;
    }

    .trix-toolbar .trix-button {
        border-bottom: none !important;
    }

    .trix-toolbar .trix-button:hover {
        background-color: #f1f5f9 !important;
    }

    .trix-toolbar .trix-button--active {
        background-color: #fee2e2 !important;
    }

    /* Sembunyikan tombol upload file jika tidak diperlukan */
    .trix-button-group--file-tools {
        display: none !important;
    }

    /* 6. Utility for Mobile Sidebar Overlay */
    #sidebarOverlay.active {
        display: block;
        opacity: 1;
    }

    .google-maps-container iframe {
        width: 100% !important;
        height: 100% !important;
        border: 0;
    }
    </style>
</head>

<body class="antialiased text-slate-900 bg-slate-50">

    <div id="app" class="flex h-screen overflow-hidden">

        <div id="sidebarOverlay"
            class="fixed inset-0 z-40 hidden transition-opacity duration-300 bg-slate-900/50 backdrop-blur-sm md:hidden">
        </div>

        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 flex flex-col -translate-x-full bg-white border-r shadow-xl sidebar-transition w-72 border-slate-200 md:relative md:translate-x-0">

            <div class="flex items-center justify-between h-20 px-6 border-b border-slate-100">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div
                        class="flex items-center justify-center flex-shrink-0 w-10 h-10 font-black text-white shadow-lg bg-emerald-600 rounded-xl shadow-emerald-200">
                        LP
                    </div>
                    <div id="sidebarLogoText" class="opacity-100 sidebar-transition whitespace-nowrap">
                        <div class="text-sm font-bold tracking-tight text-slate-800">LOREM IPSUM</div>
                        <div class="text-[10px] font-medium text-slate-400 uppercase tracking-widest">Admin Panel</div>
                    </div>
                </div>
                <button id="collapseBtn"
                    class="hidden p-2 transition-colors rounded-lg md:block hover:bg-slate-50 text-slate-400 hover:text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <p id="navLabel" class="px-2 mb-2 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Menu
                    Utama</p>

                <a href="/dashboard"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Dashboard</span>
                </a>

                <a href="/dashboard/visimisi"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/visimisi*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/visimisi*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Visi Misi</span>
                </a>

                <a href="/dashboard/posts"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/posts*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/posts*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Postingan</span>
                </a>

                <a href="/dashboard/galery"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/galery*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/galery*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Galery</span>
                </a>

                <a href="/dashboard/pengumuman"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/pengumuman*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/pengumuman*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Pengumuman</span>
                </a>

                <a href="/dashboard/struktur-organisasi"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/struktur-organisasi*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/struktur-organisasi*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Aparatur</span>
                </a>

                <a href="/dashboard/population"
                    class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/population*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div
                        class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/population*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="label sidebar-transition">Kependudukan</span>
                </a>

                <div class="pt-4 mt-4 border-t border-slate-100">
                    <p id="navLabelSettings"
                        class="px-2 mb-2 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Sistem</p>
                    <a href="/dashboard/home"
                        class="flex items-center gap-3 px-3 py-3 font-medium transition-all rounded-xl group {{ Request::is('dashboard/home*') ? 'nav-active' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div
                            class="p-1.5 rounded-lg transition-colors {{ Request::is('dashboard/home*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 group-hover:bg-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="label sidebar-transition">Pengaturan</span>
                    </a>

                    <a href="/"
                        class="flex items-center gap-3 px-3 py-3 font-medium transition-all text-emerald-500 rounded-xl hover:bg-emerald-50">
                        <div class="p-1.5 rounded-lg bg-emerald-100 text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </div>
                        <span class="label sidebar-transition">Lihat Website</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                <div class="flex items-center gap-3 px-2 py-1">
                    <div
                        class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center text-white text-[10px] font-bold">
                        AD</div>
                    <div class="overflow-hidden label sidebar-transition">
                        <p class="text-xs font-bold truncate text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-500 italic">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            <header
                class="flex items-center justify-between flex-shrink-0 h-20 px-4 border-b border-slate-200 glass-header md:px-8">
                <div class="flex items-center gap-4">
                    <button id="mobileMenuBtn"
                        class="p-2 transition-colors rounded-xl md:hidden hover:bg-slate-100 text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </button>
                    <h1 id="pageTitle" class="text-xl font-bold tracking-tight text-slate-800">Dashboard Overview</h1>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden text-right md:block">
                        <p class="text-xs font-bold text-slate-800">Sistem Aktif</p>
                        <p class="text-[10px] text-emerald-500 font-medium flex items-center justify-end gap-1">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Online
                        </p>
                    </div>
                    <button
                        class="relative p-2 transition-colors bg-white border border-slate-200 rounded-xl hover:bg-slate-50 text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span
                            class="absolute top-2 right-2.5 w-2 h-2 bg-emerald-500 border-2 border-white rounded-full"></span>
                    </button>
                </div>
            </header>

            <main class="flex-1 p-4 overflow-y-auto md:p-8 scrollbar-hide">
                <div class="mx-auto max-w-7xl animate-fade-in">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <script>
    const sidebar = document.getElementById('sidebar');
    const collapseBtn = document.getElementById('collapseBtn');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const overlay = document.getElementById('sidebarOverlay');
    const logoText = document.getElementById('sidebarLogoText');
    const navLabels = [document.getElementById('navLabel'), document.getElementById('navLabelSettings')];

    // Toggle Desktop Sidebar
    collapseBtn.addEventListener('click', () => {
        sidebar.classList.toggle('w-72');
        sidebar.classList.toggle('w-24');
        logoText.classList.toggle('opacity-0');
        logoText.classList.toggle('absolute');

        navLabels.forEach(label => {
            label.classList.toggle('opacity-0');
        });

        document.querySelectorAll('.label').forEach(el => {
            el.classList.toggle('hidden');
        });

        // Rotate Button
        collapseBtn.classList.toggle('rotate-180');
    });

    // Mobile Logic
    mobileBtn.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });
    </script>
</body>

</html>
