<x-admin-layout>
    <main class="min-h-screen py-6 text-gray-900 bg-gray-100">
        <div class="container px-3 mx-auto">
            <article class="max-w-3xl p-6 mx-auto bg-white shadow rounded-2xl">

                <h1 class="mb-4 text-2xl font-bold">Edit Anggota</h1>

                <form action="/dashboard/struktur-organisasi/{{ $struktur->id }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4 sm:space-y-5">
                    @method('PUT') @csrf

                    <div>
                        <label class="block mb-1 text-sm font-medium">Nama</label>
                        <input type="text" name="nama" id="nama" requiemerald
                            class="w-full p-3 border rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500"
                            autofocus value="{{ old('nama', $struktur->nama) }}">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium">Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" class="w-full p-3 bg-gray-100 border rounded-lg"
                            value="{{ old('jabatan', $struktur->jabatan) }}">
                    </div>


                    <div>
                        <label class="block mb-1 text-sm font-medium">Urutan</label>
                        <input type="number" name="urutan" id="urutan" id="urutan"
                            class="w-full p-3 bg-gray-100 border rounded-lg"
                            value="{{ old('urutan', $struktur->urutan) }}">
                    </div>


                    <div>
                        <label class="block mb-1 text-sm font-medium">Cover Image</label>
                        <input type="hidden" name="oldImage" value="{{ $struktur->image }}">

                        @if ($struktur->image)
                        <img src="{{ asset('storage/' . $struktur->image) }}"
                            class="w-full mb-3 rounded-lg sm:max-w-md img-preview">
                        @else
                        <img class="w-full mb-3 rounded-lg sm:max-w-md img-preview">
                        @endif

                        <input type="file" name="image" id="image" class="w-full p-3 border rounded-lg
                                                @error('image') is-invalid @enderror" onchange="previewImage()">

                        @error('image')
                        <p class="mt-2 text-sm text-emerald-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi"
                            class="w-full p-3 bg-gray-100 border rounded-lg"
                            value="{{ old('deskripsi', $struktur->deskripsi) }}">
                    </div>

                    {{-- ACTION --}}
                    <div class="sticky bottom-0 flex gap-3 pt-4 mt-6 bg-white border-t border-gray-200">
                        <a href="/dashboard/struktur-organisasi"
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
    function previewImage() {
        const image = document.querySelector('#image');
        const previewImage = document.querySelector('.img-preview');

        previewImage.style.display = 'block'

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            previewImage.src = oFREvent.target.result;
        };
    }
    </script>
</x-admin-layout>
