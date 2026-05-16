<x-layout>
    <button onclick="history.back()"
        class="fixed flex items-center gap-2 px-4 py-2 text-xs font-bold transition-all duration-300 border rounded-full shadow-sm z-35 top-6 left-6 bg-white/80 backdrop-blur-md border-slate-200 text-slate-700 hover:text-emerald-600 hover:border-emerald-200 group">
        <span class="transition-transform group-hover:-translate-x-1">←</span> Kembali
    </button>

    <section id="pengumuman" class="relative px-4 py-24 overflow-hidden bg-white md:px-8 md:py-32">
        <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-b from-slate-50 to-transparent -z-10"></div>

        <div class="max-w-5xl mx-auto">
            {{-- HEADER --}}
            <div class="mb-16 text-center" data-aos="fade-down">
                <span class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black tracking-[0.3em] text-emerald-600 bg-emerald-50 rounded-full uppercase">Arsip Informasi</span>
                <h2 class="text-4xl font-black tracking-tight md:text-5xl text-slate-900">Pengumuman</h2>
                <div class="w-12 h-1.5 mx-auto mt-6 bg-emerald-600 rounded-full"></div>
            </div>

            {{-- HERO PENGUMUMAN (Highlight Utama) --}}
            @if ($heroPengumuman)
            <div class="mb-16 group" data-aos="fade-up">
                <div class="relative p-8 md:p-12 bg-white border border-slate-100 rounded-[2.5rem] overflow-hidden shadow-xl  shadow-emerald-600 transition-all duration-500 hover:-translate-y-1">
                    <div class="absolute top-0 right-0 w-64 h-64 translate-x-1/2 -translate-y-1/2 rounded-full bg-emerald-600/10 blur-3xl"></div>

                    <div class="relative z-10 text-center md:text-left">
                        <div class="flex flex-col items-center gap-4 mb-6 md:flex-row">
                            <span class="px-3 py-1 text-[10px] font-black text-white bg-emerald-600 rounded-lg uppercase tracking-widest">Terbaru</span>
                            <span class="text-xs font-bold text-slate-400">{{ $heroPengumuman->created_at->format('d F Y') }}</span>
                        </div>

                        <h3 class="mb-6 text-2xl font-black leading-tight text-slate-900 md:text-4xl">
                            {{ $heroPengumuman->title }}
                        </h3>

                        <p class="max-w-3xl mb-10 text-base leading-relaxed text-slate-500 md:text-lg">
                            {{ Str::words(strip_tags($heroPengumuman->body), 35, '...') }}
                        </p>

                        <div class="flex flex-col items-center justify-between gap-6 pt-8 border-t border-white/10 md:flex-row">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-10 h-10 text-sm font-bold text-white rounded-full bg-white/10">
                                    {{ substr($heroPengumuman->author->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-bold text-white">{{ $heroPengumuman->author->name }}</span>
                            </div>
                            <a href="/detailPengumuman/{{ $heroPengumuman->slug }}"
                                class="px-8 py-4 text-xs font-bold tracking-widest text-white uppercase transition-all bg-emerald-600 rounded-2xl hover:bg-white hover:text-slate-900">
                                Baca Pengumuman Lengkap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- LIST PENGUMUMAN SEBELUMNYA --}}
            <div class="space-y-4">
                <h4 class="flex items-center gap-3 mb-8 text-sm font-bold tracking-widest uppercase text-slate-400">
                    <span class="flex-1 h-px bg-slate-100"></span>
                    Pengumuman Sebelumnya
                    <span class="flex-1 h-px bg-slate-100"></span>
                </h4>

                <div class="grid grid-cols-1 gap-4">
                    @foreach ($pengumuman as $item)
                    <div class="relative p-2 transition-all duration-300 bg-white border shadow-md border-slate-100 rounded-3xl shadow-emerald-500 group hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-300"
                        data-aos="fade-up">
                        <div class="flex flex-col gap-4 p-4 md:flex-row md:items-center md:gap-8">

                            <div class="flex flex-row items-center justify-center gap-3 px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl group-hover:bg-emerald-50 group-hover:border-emerald-100 transition-colors md:flex-col md:min-w-[100px]">
                                <span class="text-2xl font-black text-slate-900 group-hover:text-emerald-600">{{ $item->created_at->format('d') }}</span>
                                <span class="text-xs font-bold tracking-widest uppercase text-slate-400">{{ $item->created_at->format('M Y') }}</span>
                            </div>

                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest px-2 py-0.5 bg-emerald-50 rounded">Informasi</span>
                                    <span class="text-[10px] font-medium text-slate-400">• {{ $item->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-lg font-bold leading-tight transition-colors text-slate-800 group-hover:text-emerald-600 md:text-xl">
                                    {{ $item->title }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500 line-clamp-1">
                                    {{ strip_tags($item->body) }}
                                </p>
                            </div>

                            <div class="hidden md:block">
                                <div class="flex items-center justify-center w-12 h-12 transition-all rounded-full bg-slate-50 text-slate-300 group-hover:bg-emerald-600 group-hover:text-white">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <a href="/detailPengumuman/{{ $item->slug }}" class="absolute inset-0"></a>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-16">
                {{ $pengumuman->links('pagination::tailwind') }}
            </div>

        </div>
    </section>

    <style>
        /* Paksa tombol ini kalah dari sidebar yang z-90 */
        button[onclick="history.back()"] {
            z-index: 35 !important;
            /* Turunkan drastis angkanya */
        }

        /* Jika sidebar terbuka, sembunyikan tombol back sepenuhnya */
        #mobileSidebar:not(.-translate-x-full)~* button[onclick="history.back()"],
        body:has(#mobileSidebar:not(.-translate-x-full)) button[onclick="history.back()"] {
            display: none !important;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const backBtn = document.querySelector('button[onclick="history.back()"]');
            if (backBtn) {
                // Pindahkan tombol ke paling bawah body agar sejajar dengan sidebar
                document.body.appendChild(backBtn);
                // Pastikan z-index tombol di bawah sidebar (30 vs 90)
                backBtn.style.zIndex = "30";
            }
        });
    </script>
</x-layout>