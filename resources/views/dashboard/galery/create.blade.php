<x-admin-layout>
    <div class="min-h-screen p-6 bg-gray-50">
        <div class="mb-6">
            <h2 class="text-3xl font-extrabold text-gray-800">Tambah Koleksi Foto Baru</h2>
            <p class="text-gray-500">Isi detail di bawah ini untuk menambahkan foto baru ke galeri.</p>
        </div>

        <div class="max-w-4xl">
            <form action="/dashboard/galery" method="post" enctype="multipart/form-data"
                class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                @csrf

                <div class="space-y-6 lg:col-span-2">
                    <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="mb-5">
                            <label for="title" class="block mb-2 text-sm font-bold text-gray-700">Judul Foto</label>
                            <input type="text" name="title" id="title"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all @error('title') border-emerald-500 @enderror"
                                placeholder="Masukkan judul yang menarik..." value="{{ old('title') }}">
                            @error('title') <p class="mt-1 text-xs text-emerald-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-2">
                            <label for="description" class="block mb-2 text-sm font-bold text-gray-700">Deskripsi
                                (Opsional)</label>
                            <textarea name="description" id="description" rows="5"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                placeholder="Ceritakan sedikit tentang foto ini...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-md transition-all transform hover:-translate-y-0.5">
                            Simpan Koleksi
                        </button>
                        <a href="/dashboard/galery"
                            class="px-6 py-3 font-semibold text-gray-700 transition-all bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                        <label class="block mb-4 text-sm font-bold text-gray-700">File Gambar</label>

                        <div class="mb-4">
                            <div
                                class="relative flex items-center justify-center overflow-hidden bg-gray-100 border-2 border-gray-300 border-dashed group aspect-square rounded-xl">
                                <img id="img-preview" class="hidden object-cover w-full h-full">
                                <div id="placeholder-text" class="p-4 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-gray-400"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-xs text-gray-500">Belum ada foto dipilih</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative">
                            <input type="file" name="image" id="image" class="hidden" onchange="previewImage()">
                            <button type="button" onclick="document.getElementById('image').click()"
                                class="w-full px-4 py-2 text-sm font-semibold text-gray-700 transition-all border border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100">
                                Pilih File
                            </button>
                        </div>
                        @error('image') <p class="mt-2 text-xs text-emerald-500">{{ $message }}</p> @enderror

                        <ul class="mt-4 space-y-1">
                            <li class="text-[10px] text-gray-400 font-medium">• Max ukuran: 2MB</li>
                            <li class="text-[10px] text-gray-400 font-medium">• Format: JPG, PNG, WEBP</li>
                        </ul>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    function previewImage() {
        const image = document.querySelector('#image');
        const imgPreview = document.querySelector('#img-preview');
        const placeholder = document.querySelector('#placeholder-text');

        imgPreview.style.display = 'block';
        placeholder.style.display = 'none';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
    </script>
</x-admin-layout>
