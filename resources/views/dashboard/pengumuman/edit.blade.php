<x-admin-layout>
    <main class="min-h-screen py-6 text-gray-900 bg-gray-100 sm:py-10">
        <div class="container px-3 mx-auto sm:px-4">
            <article class="max-w-4xl p-4 mx-auto bg-white shadow-lg sm:p-8 rounded-2xl">

                <h1 class="mb-4 text-2xl font-extrabold sm:mb-6 sm:text-3xl">
                    Edit Pengumuman
                </h1>

                <form action="/dashboard/pengumuman/{{ $pengumuman->slug }}" method="POST" enctype="multipart/form-data"
                    class="space-y-4 sm:space-y-5">
                    @method('PUT')
                    @csrf

                    {{-- TITLE --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium">Judul</label>
                        <input type="text" name="title" id="title" required
                            class="w-full p-3 border rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500"
                            autofocus value="{{ old('title', $pengumuman->title) }}">
                    </div>

                    {{-- SLUG --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium">Slug (Otomatis)</label>
                        <input type="text" name="slug" id="slug" readonly
                            class="w-full p-3 bg-gray-100 border rounded-lg"
                            value="{{ old('slug', $pengumuman->slug) }}">
                    </div>

                    {{-- --- BAGIAN WAKTU & HARI (SAMA DENGAN CREATE TAPI DENGAN VALUE) --- --}}
                    <div class="grid grid-cols-1 gap-4 p-4 border border-gray-200 md:grid-cols-2 bg-gray-50 rounded-xl">
                        {{-- START AT --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium">Waktu Mulai</label>
                            <input type="datetime-local" name="start_at" id="start_at" required
                                class="w-full p-3 border rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500"
                                value="{{ old('start_at', $pengumuman->start_at ? $pengumuman->start_at->format('Y-m-d\TH:i') : '') }}">
                        </div>

                        {{-- END AT --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium">Waktu Selesai</label>
                            <input type="datetime-local" name="end_at" id="end_at"
                                class="w-full p-3 border rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500 disabled:bg-gray-200 disabled:cursor-not-allowed"
                                value="{{ old('end_at', $pengumuman->end_at ? $pengumuman->end_at->format('Y-m-d\TH:i') : '') }}">

                            <div class="flex items-center mt-2">
                                <input type="checkbox" name="is_until_finish" id="is_until_finish"
                                    class="w-4 h-4 border-gray-300 rounded text-emerald-600 focus:ring-emerald-500"
                                    {{ old('is_until_finish', is_null($pengumuman->end_at)) ? 'checked' : '' }}>
                                <label for="is_until_finish" class="ml-2 text-sm font-medium text-gray-600 cursor-pointer">
                                    Sampai Selesai
                                </label>
                            </div>
                        </div>

                        {{-- DAYS --}}
                        <div class="md:col-span-2">
                            <label class="block mb-2 text-sm font-medium">Hari Pelaksanaan (Opsional)</label>
                            <div class="flex flex-wrap gap-3">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                    <label class="inline-flex items-center px-3 py-1 transition bg-white border rounded-full shadow-sm cursor-pointer hover:bg-emerald-50">
                                        <input type="checkbox" name="days[]" value="{{ $hari }}"
                                            class="w-4 h-4 border-gray-300 rounded text-emerald-600 focus:ring-emerald-500"
                                            {{ in_array($hari, old('days', $pengumuman->days ?? [])) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">{{ $hari }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- BODY --}}
                    <div>
                        <label for="body" class="block mb-2 text-sm font-medium">Body</label>
                        @error('body')
                            <p class="mb-2 text-sm text-emerald-500">{{ $message }}</p>
                        @enderror

                        <input id="body" type="hidden" name="body" value="{{ old('body', $pengumuman->body) }}">

                        <trix-editor input="body" class="min-h-[200px] sm:min-h-[300px]
                                   p-3 bg-white border border-gray-300 rounded-lg
                                   focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                        </trix-editor>
                    </div>

                    {{-- ACTION --}}
                    <div class="sticky bottom-0 flex gap-3 pt-4 mt-6 bg-white border-t border-gray-200">
                        <a href="/dashboard/pengumuman"
                            class="flex-1 px-4 py-3 text-center text-white bg-gray-500 rounded-lg hover:bg-gray-600">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-white rounded-lg bg-emerald-600 hover:bg-emerald-700">
                            Update
                        </button>
                    </div>
                </form>
            </article>
        </div>
    </main>

    <script>
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');

        title.addEventListener('change', function () {
            fetch('/dashboard/pengumuman/checkSlug?title=' + title.value)
                .then(res => res.json())
                .then(data => slug.value = data.slug);
        });

        // Logika Checkbox Waktu Selesai
        const checkboxSelesai = document.querySelector('#is_until_finish');
        const inputEndAt = document.querySelector('#end_at');

        function toggleEndAt() {
            if (checkboxSelesai.checked) {
                inputEndAt.value = '';
                inputEndAt.disabled = true;
                inputEndAt.classList.add('bg-gray-200');
            } else {
                inputEndAt.disabled = false;
                inputEndAt.classList.remove('bg-gray-200');
            }
        }

        checkboxSelesai.addEventListener('change', toggleEndAt);

        // Jalankan saat load untuk inisialisasi status input
        window.addEventListener('DOMContentLoaded', toggleEndAt);

        document.addEventListener('trix-file-accept', function (e) {
            e.preventDefault();
        });
    </script>
</x-admin-layout>
