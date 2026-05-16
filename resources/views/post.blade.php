<x-layout>
    <button onclick="history.back()"
        class="fixed flex items-center gap-2 px-4 py-2 text-xs font-bold transition-all duration-300 border rounded-full shadow-lg top-6 left-6 bg-white/90 backdrop-blur-md border-slate-200 text-slate-700 hover:text-emerald-600 hover:border-emerald-200 group">
        <span class="transition-transform group-hover:-translate-x-1">←</span> Kembali
    </button>

    <main class="min-h-screen pb-12 mt-10 md:mt-20 bg-slate-50/50 md:pb-20">
        <div class="max-w-6xl px-4 mx-auto md:px-6">

            <div class="relative pt-20 -mt-4 md:pt-10" data-aos="zoom-in">
                <div class="overflow-hidden shadow-2xl rounded-[1.5rem] md:rounded-[2rem] h-[250px] md:h-[500px]">
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                            class="object-cover w-full h-full transition-transform duration-700 hover:scale-105">
                    @else
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c" alt="{{ $post->title }}"
                            class="object-cover w-full h-full">
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 mt-8 lg:grid-cols-12 lg:gap-12 md:mt-12">

                <aside class="order-1 lg:col-span-4 lg:order-1">
                    <div class="lg:sticky lg:top-24">
                        <div class="p-6 md:p-8 bg-white border border-slate-200 rounded-[1.5rem] md:rounded-[2rem] shadow-sm">
                            <span class="inline-block px-3 py-1 mb-4 text-[10px] font-black tracking-widest text-white uppercase bg-emerald-800 rounded-full md:mb-6">
                                Berita Utama
                            </span>

                            <h1 class="mb-6 text-xl font-black leading-tight md:text-3xl text-slate-900">
                                {{ $post->title }}
                            </h1>

                            <div class="pt-6 space-y-4 border-t border-slate-100">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center w-10 h-10 font-bold border rounded-full text-emerald-600 border-emerald-100 bg-emerald-50 shrink-0">
                                        {{ substr($post->author->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Penulis</p>
                                        <p class="text-sm font-bold text-slate-800">{{ $post->author->name }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center w-10 h-10 border rounded-full bg-slate-50 text-slate-400 border-slate-100 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Diterbitkan</p>
                                        <p class="text-sm font-bold text-slate-800">{{ $post->created_at->format('d M, Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-6 mt-8 border-t border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 text-center">Bagikan Info</p>
                                <div class="flex justify-center gap-4">
                                    <button class="p-3 transition-colors rounded-full bg-slate-50 hover:bg-green-100 hover:text-green-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.407 3.481 2.241 2.242 3.48 5.226 3.481 8.408-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.301 1.657zm4.373-4.547c1.516.903 3.303 1.38 5.127 1.381 5.485 0 9.949-4.464 9.952-9.95.001-2.658-1.033-5.156-2.912-7.034-1.879-1.878-4.375-2.911-7.032-2.912-5.488 0-9.954 4.465-9.956 9.953-.001 1.91.531 3.774 1.54 5.382l-1.01 3.689 3.77-.988z"/></svg>
                                    </button>
                                    <button class="p-3 transition-colors rounded-full bg-slate-50 hover:bg-emerald-100 hover:text-emerald-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <article class="order-2 lg:col-span-8 bg-white p-6 md:p-12 border border-slate-200 rounded-[1.5rem] md:rounded-[2.5rem] shadow-sm">
                    <div class="prose prose-slate prose-base md:prose-xl max-w-none
                        prose-p:text-slate-600 prose-p:leading-[1.8]
                        prose-headings:text-slate-900 prose-headings:font-black
                        prose-strong:text-slate-900 prose-img:rounded-2xl md:prose-img:rounded-3xl prose-img:shadow-lg
                        prose-blockquote:border-l-4 prose-blockquote:border-emerald-800 prose-blockquote:bg-emerald-50/50 prose-blockquote:py-2 prose-blockquote:px-6 prose-blockquote:rounded-r-xl">
                        {!! $post->body !!}
                    </div>

                    <div class="flex flex-col gap-4 pt-8 mt-12 border-t border-slate-100 md:flex-row md:items-center md:justify-between md:mt-16">
                        <p class="text-[10px] font-bold text-slate-400 text-center md:text-left md:text-xs">© {{ date('Y') }} DESA DIGITAL - Informasi Publik</p>
                        <a href="/posts" class="text-[10px] font-black text-emerald-700 uppercase tracking-[0.2em] hover:text-emerald-600 transition-colors text-center md:text-xs">Lihat Berita Lainnya →</a>
                    </div>
                </article>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const backBtn = document.querySelector('button[onclick="history.back()"]');
            if (backBtn) {
                document.body.appendChild(backBtn);
                backBtn.style.zIndex = "30"; 
            }
        });
    </script>
</x-layout>