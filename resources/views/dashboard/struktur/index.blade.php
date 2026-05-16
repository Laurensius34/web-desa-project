<x-admin-layout>
    <main class="min-h-screen py-10 antialiased bg-slate-50">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 mb-8 md:flex-row md:items-end md:justify-between">
                <div>
                    <nav class="flex mb-2 text-xs font-medium tracking-wider uppercase text-slate-400">
                        <span>Profil Desa</span>
                        <span class="mx-2">/</span>
                        <span class="text-emerald-600">Struktur Organisasi</span>
                    </nav>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Aparatur & Struktur</h1>
                    <p class="mt-1 text-sm text-slate-500">Kelola daftar pengurus dan jabatan struktural organisasi
                        Anda.</p>
                </div>

                <div class="flex flex-col items-center gap-3 sm:flex-row">
                    @if (session()->has('success'))
                    <div
                        class="flex items-center px-4 py-2 text-sm font-medium border text-emerald-700 bg-emerald-50 border-emerald-200 rounded-xl animate-fade-in-down">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                    @endif

                    <a href="/dashboard/struktur-organisasi/create"
                        class="inline-flex items-center justify-center w-full px-6 py-3 text-sm font-bold text-white transition-all transform shadow-lg sm:w-auto bg-emerald-600 rounded-xl shadow-emerald-200 hover:bg-emerald-700 hover:shadow-emerald-300 active:scale-95">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Tambah Anggota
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
                                    Anggota</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-left uppercase text-slate-500">
                                    Jabatan</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-center uppercase text-slate-500">
                                    Urutan</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold tracking-widest text-right uppercase text-slate-500">
                                    Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($struktur as $item)
                            <tr class="transition-colors hover:bg-slate-50/80 group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="relative">
                                            <img src="{{ asset('storage/' . $item->image) }}"
                                                class="object-cover w-12 h-12 transition-all rounded-full ring-2 ring-slate-100 group-hover:ring-emerald-100">
                                            <div
                                                class="absolute bottom-0 right-0 w-3 h-3 border-2 border-white rounded-full bg-emerald-500">
                                            </div>
                                        </div>
                                        <div class="font-bold text-slate-800">{{ $item->nama }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center px-3 py-1 text-xs font-semibold tracking-tighter text-blue-700 uppercase border border-blue-100 rounded-full bg-blue-50">
                                        {{ $item->jabatan }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm font-bold text-center text-slate-400">
                                    #{{ $item->urutan }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('struktur-organisasi.show', $item->id) }}"
                                            class="p-2 transition-all bg-white border text-slate-400 border-slate-200 rounded-xl hover:text-blue-600 hover:border-blue-100 hover:bg-blue-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('struktur-organisasi.edit', $item->id) }}"
                                            class="p-2 transition-all bg-white border text-slate-400 border-slate-200 rounded-xl hover:text-amber-600 hover:border-amber-100 hover:bg-amber-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('struktur-organisasi.destroy', $item->id) }}"
                                            method="POST" class="inline">
                                            @csrf @method('delete')
                                            <button onclick="return confirm('Hapus data ini?')"
                                                class="p-2 transition-all bg-white border text-slate-400 border-slate-200 rounded-xl hover:text-emerald-600 hover:border-emerald-100 hover:bg-emerald-50">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-1 divide-y divide-slate-100 md:hidden">
                    @foreach ($struktur as $item)
                    <div class="flex flex-col gap-4 p-5 bg-white">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <img src="{{ asset('storage/' . $item->image) }}"
                                    class="object-cover w-16 h-16 border rounded-full shadow-sm border-slate-200">
                                <span
                                    class="absolute -top-1 -left-1 flex items-center justify-center w-6 h-6 text-[10px] font-bold text-white bg-slate-800 rounded-full">
                                    {{ $item->urutan }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0 font-medium">
                                <h3 class="font-bold leading-tight text-slate-900">{{ $item->nama }}</h3>
                                <p class="text-xs text-blue-600 font-semibold uppercase mt-0.5">{{ $item->jabatan }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <a href="{{ route('struktur-organisasi.show', $item->id) }}"
                                class="flex items-center justify-center py-2.5 text-xs font-bold text-blue-600 bg-blue-50 rounded-xl active:bg-blue-100">
                                View
                            </a>
                            <a href="{{ route('struktur-organisasi.edit', $item->id) }}"
                                class="flex items-center justify-center py-2.5 text-xs font-bold text-amber-600 bg-amber-50 rounded-xl active:bg-amber-100">
                                Edit
                            </a>
                            <form action="{{ route('struktur-organisasi.destroy', $item->id) }}" method="POST"
                                class="w-full">
                                @csrf @method('delete')
                                <button onclick="return confirm('Hapus?')"
                                    class="w-full flex items-center justify-center py-2.5 text-xs font-bold text-emerald-600 bg-emerald-50 rounded-xl active:bg-emerald-100">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

            <p class="mt-6 text-center text-[11px] text-slate-400 uppercase tracking-[0.2em]">Total Aparatur:
                {{ $struktur->count() }} Orang
            </p>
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
