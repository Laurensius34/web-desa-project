<x-admin-layout>
    <main class="min-h-screen py-10 antialiased bg-slate-50">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 mb-8 md:flex-row md:items-end md:justify-between">
                <div>
                    <nav class="flex mb-2 text-xs font-medium tracking-wider uppercase text-slate-400">
                        <span>Dashboard</span>
                        <span class="mx-2">/</span>
                        <span class="text-emerald-600">Home Content</span>
                    </nav>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Home Preview</h1>
                    <p class="mt-1 text-sm text-slate-500">Tampilan konten yang sedang aktif di halaman utama website
                        Anda.</p>
                </div>

                <div class="flex items-center gap-3">
                    @if (session()->has('success'))
                    <div id="toast-success"
                        class="flex items-center px-4 py-2 text-sm border text-emerald-700 bg-emerald-50 border-emerald-200 rounded-xl animate-fade-in-down">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                    @endif

                    <a href="/dashboard/home/edit"
                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all shadow-lg bg-emerald-600 rounded-xl shadow-emerald-200 hover:bg-emerald-700 hover:shadow-emerald-300 active:scale-95">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Edit Content
                    </a>
                </div>
            </div>

            <div class="grid gap-8">
                <section class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-3xl">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="flex items-center text-sm font-bold tracking-widest uppercase text-slate-800">
                            <span class="w-2 h-2 mr-2 rounded-full bg-emerald-600"></span>
                            Hero Section
                        </h2>
                    </div>

                    <div class="p-8">
                        <div
                            class="flex flex-col items-center py-8 mb-12 border rounded-2xl bg-gradient-to-b from-slate-50 to-white border-slate-100">
                            <span class="mb-4 text-xs font-semibold tracking-widest uppercase text-slate-400">Current
                                Logo</span>
                            @if($home && $home->logo_image)
                            <div class="relative group">
                                    <img id="preview-logo_image"
                                        src="{{ $home->logo_image ? asset('storage/' . $home->logo_image) : 'https://via.placeholder.com/150' }}"
                                        class="object-cover w-32 h-32 p-1 transition-colors border-2 border-dashed rounded-full border-slate-300 group-hover:border-emerald-400">
                                </div>
                            @else
                            <div
                                class="flex items-center justify-center w-32 h-32 border-2 border-dashed rounded-full bg-slate-100 border-slate-300">
                                <span class="text-xs italic text-slate-400">No Logo</span>
                            </div>
                            @endif
                        </div>

                        <div class="grid gap-8 lg:grid-cols-12">
                            <div class="space-y-6 lg:col-span-4">
                                <div>
                                    <label
                                        class="block mb-2 text-xs font-bold tracking-wider uppercase text-slate-500">Hero
                                        Title</label>
                                    <div class="text-xl font-bold leading-tight text-slate-900">
                                        {{ $home->hero_title ?? 'Belum diisi' }}
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block mb-2 text-xs font-bold tracking-wider uppercase text-slate-500">Hero
                                        Subtitle</label>
                                    <div class="pl-4 italic leading-relaxed border-l-4 border-emerald-100 text-slate-600">
                                        {{ $home->hero_subtitle ?? 'Belum diisi' }}
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-8">
                                <label
                                    class="block mb-2 text-xs font-bold tracking-wider uppercase text-slate-500">Banner
                                    Preview</label>
                                @if($home && $home->hero_image)
                                <div
                                    class="relative overflow-hidden border shadow-md group rounded-2xl border-slate-200">
                                    <img src="{{ asset('storage/' . $home->hero_image) }}"
                                        class="object-cover w-full h-64 transition-transform duration-500 md:h-80 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                                </div>
                                @else
                                <div
                                    class="flex items-center justify-center h-64 border-2 border-dashed rounded-2xl bg-slate-50 border-slate-200">
                                    <p class="text-sm italic text-slate-400">Belum ada gambar hero</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-3xl">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="flex items-center text-sm font-bold tracking-widest uppercase text-slate-800">
                            <span class="w-2 h-2 mr-2 rounded-full bg-slate-800"></span>
                            About Section
                        </h2>
                    </div>

                    <div class="p-8">
                        <div class="grid gap-10 lg:grid-cols-2">
                            <div class="order-2 lg:order-1">
                                <label
                                    class="block mb-3 text-xs font-bold tracking-wider uppercase text-slate-500">About
                                    Description</label>
                                <div
                                    class="p-6 leading-loose prose whitespace-pre-line border prose-slate bg-slate-50 rounded-2xl text-slate-700 border-slate-100">
                                    {{ $home->about_text ?? 'Belum diisi' }}
                                </div>
                            </div>

                            <div class="order-1 lg:order-2">
                                <label
                                    class="block mb-3 text-xs font-bold tracking-wider uppercase text-slate-500">About
                                    Image Visual</label>
                                @if($home && $home->about_image)
                                <div
                                    class="h-full overflow-hidden border shadow-lg rounded-2xl border-slate-200 max-h-80">
                                    <img src="{{ asset('storage/' . $home->about_image) }}"
                                        class="object-cover w-full h-full transition-all duration-700 hover:scale-105">
                                </div>
                                @else
                                <div
                                    class="flex items-center justify-center h-64 border-2 border-dashed rounded-2xl bg-slate-50 border-slate-200">
                                    <p class="text-sm italic text-slate-400">Belum ada gambar about</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="px-8 my-6">
                        <div class="w-full h-px bg-slate-100"></div>
                    </div>

                    <div class="p-8 bg-white border-t border-slate-100">
                        <label class="block mb-6 text-xs font-bold text-slate-500 uppercase tracking-[0.2em]">Detailed
                            Information</label>

                        <div class="space-y-0 overflow-hidden border border-slate-200 rounded-2xl">

                            <div class="flex flex-col border-b md:flex-row border-slate-100">
                                <div class="flex items-center w-full gap-3 p-4 md:w-1/3 bg-slate-50/50 md:p-5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                    <span class="text-sm font-bold text-slate-700">Alamat Kantor</span>
                                </div>
                                <div class="w-full p-4 bg-white md:w-2/3 md:p-5">
                                    <p class="text-sm leading-relaxed whitespace-pre-line text-slate-600">
                                        {{ $home->address ?? 'Belum diatur' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-col border-b md:flex-row border-slate-100">
                                <div class="flex items-center w-full gap-3 p-4 md:w-1/3 bg-slate-50/50 md:p-5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <span class="text-sm font-bold text-slate-700">Kontak Utama</span>
                                </div>
                                <div class="w-full p-4 bg-white md:w-2/3 md:p-5">
                                    <p class="text-sm font-medium text-slate-600">
                                        {{ $home->contact ?? 'Belum diatur' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row">
                                <div class="flex items-center w-full gap-3 p-4 md:w-1/3 bg-slate-50/50 md:p-5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-sm font-bold text-slate-700">Email Instansi</span>
                                </div>
                                <div class="w-full p-4 bg-white md:w-2/3 md:p-5">
                                    <p class="text-sm font-medium text-slate-600">
                                        {{ $home->email ?? 'Belum diatur' }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                {{-- SOCIAL MEDIA & MAPS PREVIEW SECTION --}}
                <section class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-3xl">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="flex items-center text-sm font-bold tracking-widest uppercase text-slate-800">
                            <span class="w-2 h-2 mr-2 bg-blue-600 rounded-full"></span>
                            Social Media & Maps
                        </h2>
                    </div>

                    <div class="p-8">
                        <div class="grid gap-8 lg:grid-cols-2">
                            {{-- Sosmed List --}}
                            <div class="space-y-4">
                                <label
                                    class="block mb-4 text-xs font-bold tracking-wider uppercase text-slate-500">Social
                                    Media Links</label>

                                <div class="grid gap-3">
                                    {{-- Instagram --}}
                                    <div
                                        class="flex items-center p-4 border border-slate-100 rounded-2xl bg-slate-50/50">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 mr-4 text-white rounded-full shadow-md bg-gradient-to-tr from-purple-500 via-emerald-500 to-yellow-500">
                                            <i class="fab fa-instagram"></i>
                                        </div>
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                                Instagram</p>
                                            <p class="text-sm font-medium truncate text-slate-700">
                                                {{ $home->instagram_link ?? 'Belum diatur' }}</p>
                                        </div>
                                    </div>

                                    {{-- TikTok --}}
                                    <div
                                        class="flex items-center p-4 border border-slate-100 rounded-2xl bg-slate-50/50">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 mr-4 text-white bg-black rounded-full shadow-md">
                                            <i class="fab fa-tiktok"></i>
                                        </div>
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                                TikTok</p>
                                            <p class="text-sm font-medium truncate text-slate-700">
                                                {{ $home->tiktok_link ?? 'Belum diatur' }}</p>
                                        </div>
                                    </div>

                                    {{-- Facebook/Twitter (Opsional: Gabungkan atau pilih salah satu) --}}
                                    <div
                                        class="flex items-center p-4 border border-slate-100 rounded-2xl bg-slate-50/50">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 mr-4 text-white bg-blue-600 rounded-full shadow-md">
                                            <i class="fab fa-facebook-f"></i>
                                        </div>
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                                Facebook</p>
                                            <p class="text-sm font-medium truncate text-slate-700">
                                                {{ $home->facebook_link ?? 'Belum diatur' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Maps Preview --}}
                            <div class="flex flex-col">
                                <label class="block mb-4 text-xs font-bold tracking-wider uppercase text-slate-500">
                                    Google Maps Preview
                                </label>
                                <div
                                    class="flex-1 min-h-[300px] relative group overflow-hidden rounded-2xl border-2 border-slate-100 shadow-inner bg-slate-50">
                                    @if($home && $home->google_maps_iframe)
                                    {{-- Kita hapus pointer-events-none agar bisa interaksi --}}
                                    <div class="w-full h-full google-maps-container">
                                        {!! $home->google_maps_iframe !!}
                                    </div>
                                    @else
                                    <div class="flex flex-col items-center justify-center h-full">
                                        <svg class="w-12 h-12 mb-2 text-slate-200" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                        </svg>
                                        <p class="text-xs italic text-slate-400">Peta belum dikonfigurasi</p>
                                    </div>
                                    @endif
                                </div>
                            </div>


                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-8 text-xs text-center text-slate-400">
                Last updated: {{ $home ? $home->updated_at->diffForHumans() : '-' }}
            </div>
        </div>
    </main>

    <style>
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-down {
        animation: fadeInDown 0.5s ease-out;
    }
    </style>
</x-admin-layout>
