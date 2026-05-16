<x-admin-layout>
    <main class="min-h-screen py-6 text-gray-900 bg-gray-100 sm:py-10">
        <div class="container px-3 mx-auto sm:px-4">
            <article class="max-w-4xl mx-auto overflow-hidden bg-white shadow-lg rounded-2xl">

                <div class="p-4 sm:p-8">

                    {{-- Author & Date Created --}}
                    <div class="flex items-start justify-between mb-4 sm:mb-6">
                        <address class="flex items-center not-italic">
                            <div>
                                <p class="text-xs text-gray-500 sm:text-sm">Penulis</p>
                                <p class="block text-base font-semibold text-gray-900 sm:text-lg">
                                    {{ $pengumuman->author->name }}
                                </p>
                            </div>
                        </address>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 sm:text-sm">Dibuat pada</p>
                            <p class="text-sm font-medium text-gray-700">
                                {{ $pengumuman->created_at->translatedFormat('d M Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- Info Waktu Pelaksanaan --}}
                    <div class="p-4 mb-6 border-l-4 border-emerald-600 bg-emerald-50 rounded-r-xl">
                        <h3 class="mb-2 text-sm font-bold tracking-wider uppercase text-emerald-800">Jadwal Pelaksanaan</h3>
                        <div class="grid grid-cols-1 text-sm md:grid-cols-2 gap-y-2 sm:text-base">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-700">Waktu:</span>
                                <span class="text-gray-900">
                                    {{ $pengumuman->start_at->translatedFormat('d F Y (H:i)') }}
                                    s/d
                                    @if($pengumuman->end_at)
                                        {{ $pengumuman->end_at->translatedFormat('d F Y (H:i)') }}
                                    @else
                                        <span class="text-sm italic text-gray-500">Selesai</span>
                                    @endif
                                </span>
                            </div>
                            @if($pengumuman->days)
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-700">Hari:</span>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($pengumuman->days as $day)
                                        <span class="px-2 py-0.5 bg-white border border-emerald-200 text-emerald-700 text-xs font-bold rounded shadow-sm">
                                            {{ $day }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Title --}}
                    <h1 class="mb-4 text-2xl font-extrabold leading-snug text-gray-900 sm:mb-6 sm:text-4xl sm:leading-tight">
                        {{ $pengumuman->title }}
                    </h1>

                    {{-- Actions (sticky) --}}
                    <div class="sticky top-0 z-10 flex flex-wrap gap-2 py-3 mb-6 border-b border-gray-200 sm:gap-3 sm:mb-8 bg-white/90 backdrop-blur">
                        <a href="/dashboard/pengumuman/"
                            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition bg-green-600 rounded-lg shadow-sm sm:px-4 sm:text-sm hover:bg-green-700">
                            Back
                        </a>

                        <a href="{{ route('pengumuman.edit', $pengumuman->slug) }}"
                            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition bg-yellow-500 rounded-lg shadow-sm sm:px-4 sm:text-sm hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="/dashboard/pengumuman/{{ $pengumuman->slug }}" method="post" class="inline">
                            @method('delete')
                            @csrf
                            <button type="submit" onclick="return confirm('Are you sure?')"
                                class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition bg-red-600 rounded-lg shadow-sm sm:px-4 sm:text-sm hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </div>

                    {{-- Body --}}
                    <div class="leading-relaxed prose-sm prose text-gray-700 sm:prose-lg max-w-none">
                        {!! $pengumuman->body !!}
                    </div>

                </div>
            </article>
        </div>
    </main>
</x-admin-layout>
