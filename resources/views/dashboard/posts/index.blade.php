<x-admin-layout>
    <main class="min-h-screen py-10 antialiased bg-slate-50">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 mb-8 md:flex-row md:items-end md:justify-between">
                <div>
                    <nav class="flex mb-2 text-xs font-medium tracking-wider uppercase text-slate-400">
                        <span>Dashboard</span>
                        <span class="mx-2">/</span>
                        <span class="text-emerald-600">Postingan</span>
                    </nav>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Manajemen Konten</h1>
                    <p class="mt-1 text-sm text-slate-500">Buat, edit, dan kelola semua artikel atau berita di website
                        Anda.</p>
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

                    <a href="/dashboard/posts/create"
                        class="inline-flex items-center justify-center w-full px-6 py-3 text-sm font-bold text-white transition-all transform shadow-lg bg-emerald-600 sm:w-auto rounded-xl shadow-emerald-200 hover:bg-emerald-700 hover:shadow-emerald-300 active:scale-95">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Postingan
                    </a>
                </div>
            </div>

            <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-3xl">

                <div class="hidden md:block">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-left uppercase text-slate-500">
                                    No</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-left uppercase text-slate-500">
                                    Postingan</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-left uppercase text-slate-500">
                                    Metadata</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-center uppercase text-slate-500">
                                    Status</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-right uppercase text-slate-500">
                                    Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($posts as $post)
                            <tr class="transition-colors hover:bg-slate-50/80 group">
                                <td class="px-6 py-4 text-sm font-medium text-slate-400">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="flex-shrink-0 w-12 h-12 overflow-hidden border rounded-lg bg-slate-100 border-slate-200">
                                            @if($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}"
                                                class="object-cover w-full h-full">
                                            @else
                                            <div class="flex items-center justify-center h-full text-slate-300">
                                                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c"
                                                    alt="">
                                            </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div
                                                class="font-bold transition-colors text-slate-800 group-hover:text-emerald-600 line-clamp-1">
                                                {{ $post->title }}
                                            </div>
                                            <div class="text-xs text-slate-400 mt-0.5 italic">/{{ $post->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-slate-600">
                                        {{ $post->created_at->format('d M, Y') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 uppercase tracking-tighter">Oleh: Admin</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        Published
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="/dashboard/posts/{{ $post->slug }}"
                                            class="p-2 transition-all bg-white border shadow-sm text-slate-400 border-slate-200 rounded-xl hover:text-blue-600 hover:border-blue-100 hover:bg-blue-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="/dashboard/posts/{{ $post->slug }}/edit"
                                            class="p-2 transition-all bg-white border shadow-sm text-slate-400 border-slate-200 rounded-xl hover:text-amber-600 hover:border-amber-100 hover:bg-amber-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="/dashboard/posts/{{ $post->slug }}" method="POST" class="inline">
                                            @csrf @method('delete')
                                            <button onclick="return confirm('Hapus postingan ini?')"
                                                class="p-2 transition-all bg-white border shadow-sm text-slate-400 border-slate-200 rounded-xl hover:text-emerald-600 hover:border-emerald-100 hover:bg-emerald-50">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M4 7h16" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M10 4h4a1 1 0 011 1v2H9V5a1 1 0 011-1z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M10 11v6m4-6v6" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="p-4 mb-4 rounded-full bg-slate-50 text-slate-300">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4" />
                                            </svg>
                                        </div>
                                        <h3 class="font-bold text-slate-900">Belum Ada Postingan</h3>
                                        <p class="max-w-xs mx-auto mt-1 text-sm text-slate-500">Mulai isi konten website
                                            Anda dengan menekan tombol 'Tambah Postingan' di atas.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-1 divide-y divide-slate-100 md:hidden">
                    @forelse ($posts as $post)
                    <div class="flex flex-col gap-4 p-5">
                        <div class="flex gap-4">
                            <div
                                class="flex-shrink-0 w-16 h-16 overflow-hidden border bg-slate-100 rounded-xl border-slate-200">
                                @if($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" class="object-cover w-full h-full">
                                @else
                                <div class="flex items-center justify-center h-full text-slate-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold leading-tight text-slate-800 line-clamp-2">{{ $post->title }}</h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $post->created_at->format('d M Y') }}</span>
                                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                    <span class="text-[10px] font-bold text-emerald-600 uppercase">Published</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="/dashboard/posts/{{ $post->slug }}"
                                class="flex-1 py-2.5 text-center text-xs font-bold text-blue-600 bg-blue-50 rounded-xl active:bg-blue-100 transition-colors">View</a>
                            <a href="/dashboard/posts/{{ $post->slug }}/edit"
                                class="flex-1 py-2.5 text-center text-xs font-bold text-amber-600 bg-amber-50 rounded-xl active:bg-amber-100 transition-colors">Edit</a>
                            <form action="/dashboard/posts/{{ $post->slug }}" method="POST" class="flex-1">
                                @csrf @method('delete')
                                <button onclick="return confirm('Hapus?')"
                                    class="w-full py-2.5 text-center text-xs font-bold text-emerald-600 bg-emerald-50 rounded-xl active:bg-emerald-100 transition-colors">Delete</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="p-10 text-sm italic text-center text-slate-400">Postingan masih kosong.</div>
                    @endforelse
                </div>
            </div>

            <div class="flex items-center justify-center mt-6">
                <p class="text-[11px] text-slate-400 font-medium uppercase tracking-[0.2em]">End of Content — Total:
                    {{ $posts->count() }} Posts
                </p>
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
        animation: fadeInDown 0.4s ease-out;
    }
    </style>
</x-admin-layout>