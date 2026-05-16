<x-admin-layout>
    <div class="flex flex-col gap-4 mb-8 md:flex-row md:items-center md:justify-between animate-fade-in">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-800">Manajemen Visi & Misi</h2>
            <p class="text-sm text-slate-500">Pratinjau tampilan konten yang akan muncul di landing page utama.</p>
        </div>
        <div class="flex flex-col items-center gap-3 sm:flex-row">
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

            <a href="/dashboard/visimisi/edit"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 font-semibold text-white transition-all shadow-lg bg-emerald-600 rounded-xl shadow-emerald-200 hover:bg-emerald-700 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Konten
            </a>
        </div>
    </div>



    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="group">
            <div
                class="h-full overflow-hidden transition-all duration-300 bg-white border shadow-sm border-slate-200 rounded-xl hover:shadow-md">
                <div class="flex h-full border-l-[6px] border-emerald-600">
                    <div class="w-full p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 rounded-lg bg-emerald-50">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold tracking-widest uppercase text-slate-500">Visi Instansi</h3>
                        </div>

                        <div class="relative">
                            @if($content && $content->visi)
                            <p class="text-xl italic font-semibold leading-relaxed tracking-tight text-slate-800">
                                "{{ $content->visi }}"
                            </p>
                            @else
                            <p class="italic text-slate-400">Data visi belum diisi.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="group">
            <div
                class="h-full overflow-hidden transition-all duration-300 bg-white border shadow-sm border-slate-200 rounded-xl hover:shadow-md">
                <div
                    class="flex h-full border-l-[6px] border-slate-800 group-hover:border-emerald-600 transition-colors duration-300">
                    <div class="w-full p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 transition-colors rounded-lg bg-slate-100 group-hover:bg-emerald-50">
                                <svg class="w-5 h-5 text-slate-600 group-hover:text-emerald-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold tracking-widest uppercase text-slate-500">Misi Instansi</h3>
                        </div>

                        <div
                            class="prose prose-slate max-w-none prose-p:text-slate-600 prose-p:leading-relaxed prose-li:text-slate-700 prose-li:font-medium prose-ul:space-y-2">
                            @if($content && $content->misi)
                            {!! $content->misi !!}
                            @else
                            <p class="italic text-slate-400">Data misi belum diisi.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>