<x-admin-layout>
    <div class="mb-8 animate-fade-in">
        <nav class="flex mb-4 text-sm text-slate-500" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/dashboard/visimisi" class="hover:text-emerald-600">Visi & Misi</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 font-medium text-slate-800 md:ml-2">Edit Konten</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h2 class="text-2xl font-bold tracking-tight text-slate-800">Perbarui Visi & Misi</h2>
    </div>

    <div class="max-w-4xl mx-auto">
        <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-2xl">
            <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-lg text-emerald-600 bg-emerald-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Editor Konten</h3>
                        <p class="text-xs text-slate-500">Pastikan informasi sudah sesuai sebelum menyimpan.</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form action="/dashboard/visimisi" enctype="multipart/form-data" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">Visi Instansi</label>
                        <textarea name="visi"
                            class="w-full px-4 py-3 transition-all bg-white border outline-none border-slate-200 rounded-xl focus:ring-4 focus:ring-emerald-50 focus:border-emerald-500 text-slate-700 placeholder:text-slate-400"
                            rows="3"
                            placeholder="Contoh: Menjadi instansi terdepan dalam pelayanan...">{{ old('visi', $content->visi) }}</textarea>
                        <p class="text-[11px] text-slate-400 flex items-center gap-1 italic">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Tuliskan satu kalimat visi utama yang kuat dan inspiratif.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">Misi Instansi (List)</label>
                        <div class="relative">
                            <input id="misi" type="hidden" name="misi" value="{{ old('misi', $content->misi) }}">
                            <trix-editor input="misi" class="trix-content "></trix-editor>
                        </div>
                        <p class="text-[11px] text-slate-400 flex items-center gap-1 italic">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Gunakan tombol Bullet List (titik-titik) agar tampilan di web utama lebih rapi.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                        <a href="/dashboard/visimisi"
                            class="px-6 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-800 transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex items-center gap-2 px-8 py-2.5 text-sm font-bold text-white bg-emerald-600 rounded-xl shadow-lg shadow-emerald-200 hover:bg-emerald-700 active:scale-95 transition-all">

                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>