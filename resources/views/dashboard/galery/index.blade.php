<x-admin-layout>
    <div class="min-h-screen p-6 bg-gray-50">
        <div class="flex flex-col justify-between gap-4 mb-8 md:flex-row md:items-center">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800">Gallery Management</h2>
                <p class="mt-1 text-gray-500">Kelola koleksi foto dan konten visual dashboard Anda.</p>
            </div>
            <a href="/dashboard/galery/create"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Foto
            </a>
        </div>

        @if(session()->has('success'))
        <div class="flex items-center p-4 mb-6 text-green-800 border-l-4 border-green-500 rounded-r-lg shadow-sm bg-green-50"
            role="alert">
            <svg class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"></path>
            </svg>
            <div class="ml-3 text-sm font-medium">{{ session('success') }}</div>
        </div>
        @endif

        <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50">
                            <th class="px-6 py-4 text-xs font-semibold tracking-wider text-gray-600 uppercase">No</th>
                            <th class="px-6 py-4 text-xs font-semibold tracking-wider text-gray-600 uppercase">Preview
                            </th>
                            <th class="px-6 py-4 text-xs font-semibold tracking-wider text-gray-600 uppercase">Informasi
                                Konten</th>
                            <th
                                class="px-6 py-4 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($galeries as $g)
                        <tr class="transition-colors hover:bg-gray-50/50">
                            <td class="w-16 px-6 py-4 text-sm font-medium text-center text-gray-500">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="relative w-20 h-20 group">
                                    <img src="{{ asset('storage/' . $g->image) }}"
                                        class="object-cover w-full h-full border border-gray-200 rounded-lg shadow-sm"
                                        alt="{{ $g->title }}">
                                    <div
                                        class="absolute inset-0 transition-opacity rounded-lg opacity-0 bg-black/20 group-hover:opacity-100">
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="max-w-xs">
                                    <h4 class="text-sm font-bold text-gray-900 truncate">{{ $g->title }}</h4>
                                    <p class="mt-1 text-xs text-gray-500 line-clamp-2">
                                        {{ $g->description ?? 'Tidak ada deskripsi.' }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="/dashboard/galery/{{ $g->id }}/edit"
                                        class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-600 border border-amber-200 rounded-md text-xs font-bold hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form action="/dashboard/galery/{{ $g->id }}" method="post" class="inline">
                                        @method('delete')
                                        @csrf
                                        <button
                                            class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-md text-xs font-bold hover:bg-emerald-100 transition"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 italic text-center text-gray-400">
                                Belum ada data galeri. <a href="/dashboard/galery/create"
                                    class="text-indigo-500 underline">Tambah sekarang</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
