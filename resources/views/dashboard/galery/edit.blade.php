<x-admin-layout>
    <div class="min-h-screen p-6 bg-gray-50">
        <div class="mb-6">
            <h2 class="text-3xl font-extrabold text-gray-800">Edit Koleksi</h2>
            <p class="text-gray-500">Perbarui informasi atau ganti foto koleksi galeri Anda.</p>
        </div>

        <div class="max-w-4xl">
            <form action="/dashboard/galery/{{ $galery->id }}" method="post" enctype="multipart/form-data"
                class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                @method('put')
                @csrf

                <div class="space-y-6 lg:col-span-2">
                    <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="mb-5">
                            <label for="title" class="block mb-2 text-sm font-bold text-gray-700">Judul Foto</label>
                            <input type="text" name="title" id="title"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all @error('title') border-emerald-500 @enderror"
                                placeholder="Masukkan judul..." value="{{ old('title', $galery->title) }}">
                            @error('title') <p class="mt-1 text-xs text-emerald-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-2">
                            <label for="description"
                                class="block mb-2 text-sm font-bold text-gray-700">Deskripsi</label>
                            <textarea name="description" id="description" rows="5"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                placeholder="Edit deskripsi...">{{ old('description', $galery->description) }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="px-8 py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-lg shadow-md transition-all transform hover:-translate-y-0.5">
                            Update Perubahan
                        </button>
                        <a href="/dashboard/galery"
                            class="px-6 py-3 font-semibold text-gray-700 transition-all bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                        <label class="block mb-4 text-sm font-bold text-gray-700">Gambar Koleksi</label>

                        <div class="mb-4">
                            <div
                                class="relative flex items-center justify-center overflow-hidden bg-gray-100 border border-gray-200 group aspect-square rounded-xl">
                                <img id="img-preview" src="{{ asset('storage/' . $galery->image) }}"
                                    class="object-cover w-full h-full">

                                <div
                                    class="absolute inset-0 flex items-center justify-center transition-opacity opacity-0 bg-black/40 group-hover:opacity-100">
                                    <span class="text-xs font-medium text-white">Ganti Gambar</span>
                                </div>
                            </div>
                            <p class="text-[10px] text-center text-gray-400 mt-2 italic text-uppercase">Tampilan Saat
                                Ini</p>
                        </div>

                        <div class="relative">
                            <input type="file" name="image" id="image" class="hidden" onchange="previewImage()">
                            <button type="button" onclick="document.getElementById('image').click()"
                                class="w-full px-4 py-2 text-sm font-semibold text-gray-700 transition-all border border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100">
                                Pilih File Baru
                            </button>
                        </div>
                        @error('image') <p class="mt-2 text-xs text-emerald-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="p-4 mt-4 border rounded-lg bg-emerald-50 border-emerald-100">
                        <div class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-5 h-5 text-emerald-500"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-emerald-700">Kosongkan jika tidak ingin mengubah gambar.</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    function previewImage() {
        const image = document.querySelector('#image');
        const imgPreview = document.querySelector('#img-preview');

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
    </script>
</x-admin-layout>
