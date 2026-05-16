<x-layout>
    <button onclick="history.back()"
        class="fixed z-[35] flex items-center gap-2 px-4 py-2 text-xs font-bold transition-all duration-300 border rounded-full shadow-lg top-6 left-6 bg-white/90 backdrop-blur-md border-slate-200 text-slate-700 hover:text-emerald-600 hover:border-emerald-200 group">
        <span class="transition-transform group-hover:-translate-x-1">←</span> Kembali
    </button>

    <main class="min-h-screen pt-20 pb-16 bg-slate-50 md:pt-28">
        <div class="container px-4 mx-auto">
            <article
                class="max-w-4xl mx-auto overflow-hidden bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] rounded-[2rem] border border-slate-100">

                {{-- Header Pengumuman --}}
                <div class="relative p-6 border-b md:p-12 border-slate-50">
                    <div class="flex items-center gap-3 mb-6">
                        <span
                            class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black tracking-[0.2em] uppercase bg-emerald-600 text-white shadow-sm">
                            <span class="relative flex w-2 h-2 mr-2">
                                <span class="absolute inline-flex w-full h-full rounded-full opacity-75 bg-emerald-100 animate-ping"></span>
                                <span class="relative inline-flex w-2 h-2 bg-white rounded-full"></span>
                            </span>
                            Informasi Penting
                        </span>
                        <span class="text-xs font-bold text-slate-400">/</span>
                        <time class="text-xs font-bold tracking-widest uppercase text-slate-400">
                            {{ $pengumuman->created_at->translatedFormat('d M Y') }}
                        </time>
                    </div>

                    <h1 class="text-3xl font-black leading-tight text-slate-900 md:text-5xl md:leading-[1.15]">
                        {{ $pengumuman->title }}
                    </h1>

                    {{-- Info Jadwal (Penambahan Baru) --}}
                    <div class="grid grid-cols-1 gap-4 mt-8 md:grid-cols-2">
                        <div class="flex items-center gap-4 p-4 border rounded-2xl bg-slate-50 border-slate-100">
                            <div class="flex items-center justify-center w-10 h-10 bg-white shadow-sm text-emerald-600 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Waktu Pelaksanaan</p>
                                <p class="text-sm font-bold text-slate-700">
                                    {{ $pengumuman->start_at->translatedFormat('d F Y') }}
                                    <span class="mx-1 text-slate-300">|</span>
                                    {{ $pengumuman->start_at->format('H:i') }}
                                    @if($pengumuman->end_at)
                                        - {{ $pengumuman->end_at->format('H:i') }}
                                    @else
                                        - Selesai
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($pengumuman->days)
                        <div class="flex items-center gap-4 p-4 border rounded-2xl bg-slate-50 border-slate-100">
                            <div class="flex items-center justify-center w-10 h-10 text-blue-600 bg-white shadow-sm rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hari Spesifik</p>
                                <div class="flex flex-wrap gap-1 mt-0.5">
                                    @foreach($pengumuman->days as $day)
                                        <span class="text-xs font-bold text-blue-700">{{ $day }}{{ !$loop->last ? ',' : '' }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Body Content --}}
                <div class="relative p-6 md:p-12">
                    <div class="absolute left-0 top-12 bottom-12 w-1.5 bg-emerald-600 rounded-r-full opacity-10 hidden md:block"></div>

                    <div class="prose prose-slate prose-base md:prose-lg max-w-none prose-p:leading-relaxed prose-p:text-slate-600 prose-headings:text-slate-900 prose-headings:font-black prose-strong:text-slate-900 prose-strong:font-bold prose-li:text-slate-600 prose-img:rounded-2xl prose-img:shadow-lg">
                        {!! $pengumuman->body !!}
                    </div>

                    {{-- Footer Doc --}}
                    <div class="pt-8 mt-16 border-t border-slate-100">
                        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-10 h-10 text-xs font-bold rounded-full bg-slate-100 text-slate-500">
                                    {{ substr($pengumuman->author->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <p class="text-[10px] font-black uppercase tracking-tighter text-slate-400 text-left">Diterbitkan Oleh</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $pengumuman->author->name }}</p>
                                </div>
                            </div>

                            <button onclick="window.print()"
                                class="flex items-center gap-2 px-6 py-2.5 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-blue-800 transition-all shadow-lg active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                    </path>
                                </svg>
                                Cetak Pengumuman
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <div class="mt-12 text-center">
                <a href="/pengumuman"
                    class="text-xs font-black tracking-widest uppercase transition-colors text-slate-400 hover:text-emerald-600">
                    ← Lihat Semua Pengumuman
                </a>
            </div>
        </div>
    </main>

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
