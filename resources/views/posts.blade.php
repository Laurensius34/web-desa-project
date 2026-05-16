<x-layout>

    <!-- Back Button -->
    <button onclick="history.back()"
        class="fixed z-[30] flex items-center gap-2 px-4 py-2 text-xs font-bold transition-all duration-300 border rounded-full shadow-sm top-6 left-6 bg-white/80 backdrop-blur-md border-slate-200 text-slate-700 hover:text-emerald-600 hover:border-emerald-200 group">
        <span class="transition-transform group-hover:-translate-x-1">←</span> Kembali
    </button>

    <div class="max-w-6xl px-4 py-16 mx-auto mt-16 md:px-6 md:py-20 md:mt-20">

        <div class="mb-16 text-center" data-aos="fade-up">
            <span class="text-emerald-600 font-bold tracking-[0.3em] uppercase text-[10px]">Archive</span>
            <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">Eksplorasi Berita</h2>
            <div class="w-12 h-1.5 mx-auto mt-6 bg-emerald-600 rounded-full"></div>
        </div>

        @if ($heroPost)
        <div class="grid grid-cols-1 gap-10 mb-20 lg:grid-cols-12">

            <div class="lg:col-span-8" data-aos="fade-right">
                <div
                    class="group relative overflow-hidden bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500">
                    <div class="relative overflow-hidden aspect-video">
                        <img src="{{ $heroPost->image ? asset('storage/' . $heroPost->image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                            alt="{{ $heroPost->title }}"
                            class="object-cover w-full h-full transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent">
                        </div>

                        <div class="absolute bottom-8 left-8 right-8">
                            <div class="flex items-center gap-3 mb-4">
                                <span
                                    class="px-3 py-1 text-[10px] font-black text-white bg-emerald-600 rounded-lg uppercase tracking-widest">Terbaru</span>
                                <span class="text-xs text-slate-300">{{ $heroPost->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-2xl font-bold leading-tight text-white md:text-4xl">
                                {{ $heroPost->title }}
                            </h3>
                        </div>
                    </div>
                    <div class="p-8 md:p-10">
                        <p class="mb-6 text-lg leading-relaxed text-slate-600 line-clamp-3">
                            {{ Str::limit(strip_tags($heroPost->body), 250) }}
                        </p>
                        <a href="/post/{{ $heroPost->slug }}"
                            class="inline-flex items-center gap-2 font-bold text-emerald-600 group">
                            Baca Artikel Lengkap
                            <span class="transition-transform group-hover:translate-x-2">→</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4" data-aos="fade-left">
                @if(isset($posts[0]))
                <div class="h-full group">
                    <div
                        class="relative flex flex-col h-full p-8 transition-all duration-500 border bg-slate-50 border-slate-100 rounded-2xl hover:bg-white hover:shadow-xl">
                        <div class="mb-6 overflow-hidden rounded-md aspect-square">
                            <img src="{{ $posts[0]->image ? asset('storage/' . $posts[0]->image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                                class="object-cover w-full h-full transition-transform duration-700 group-hover:scale-110"
                                alt="{{ $posts[0]->title }}">
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mb-3">Post
                            Sebelumnya</span>
                        <h4
                            class="mb-4 text-xl font-bold leading-snug transition-colors text-slate-800 group-hover:text-emerald-600">
                            {{ $posts[0]->title }}
                        </h4>
                        <p class="mb-6 text-sm text-slate-500 line-clamp-3">
                            {{ Str::limit(strip_tags($posts[0]->body), 120) }}
                        </p>
                        <a href="/post/{{ $posts[0]->slug }}"
                            class="inline-flex items-center gap-2 mt-auto text-xs font-bold tracking-wider uppercase text-slate-400 group-hover:text-emerald-600">
                            Details →
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @else
        <div class="py-20 text-center bg-slate-50 rounded-[2.5rem] border-2 border-dashed border-slate-200">
            <p class="font-medium text-slate-400">Belum ada jejak postingan saat ini.</p>
        </div>
        @endif

        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts->skip(1) as $post)
            <div class="flex flex-col px-4 py-4 shadow-md group rounded-2xl shadow-emerald-200" data-aos="fade-up">
                <div class="relative mb-6 overflow-hidden rounded-md aspect-video ">
                    <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://images.unsplash.com/photo-1497366216548-37526070297c' }}"
                        alt="{{ $post->title }}"
                        class="object-cover w-full h-full transition-transform duration-700 group-hover:scale-105">
                    <a href="/post/{{ $post->slug }}"
                        class="absolute inset-0 transition-colors bg-slate-900/0 group-hover:bg-slate-900/10"></a>
                </div>

                <div class="px-2">
                    <div class="flex items-center gap-3 mb-3">
                        <span
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $post->created_at->format('d M Y') }}</span>
                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                        <span
                            class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">{{ $post->author->name }}</span>
                    </div>

                    <h4
                        class="mb-3 text-xl font-bold leading-snug transition-colors text-slate-800 group-hover:text-emerald-600">
                        <a href="/post/{{ $post->slug }}">{{ $post->title }}</a>
                    </h4>

                    <p class="mb-4 text-sm leading-relaxed text-slate-500 line-clamp-2">
                        {{ Str::limit(strip_tags($post->body), 100) }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10 md:mt-12">
            {{ $posts->links('pagination::tailwind') }}
        </div>

    </div>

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
