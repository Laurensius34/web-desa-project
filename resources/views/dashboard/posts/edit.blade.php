<x-admin-layout>
    <main class="min-h-screen py-6 text-gray-900 bg-gray-100 sm:py-10">
        <div class="container px-3 mx-auto sm:px-4">
            <article class="max-w-4xl p-4 mx-auto bg-white shadow-lg sm:p-8 rounded-2xl">

                <h1 class="mb-4 text-2xl font-extrabold sm:mb-6 sm:text-3xl">
                    Edit Post
                </h1>

                <form action="/dashboard/posts/{{ $post->slug }}" method="POST" enctype="multipart/form-data"
                    class="space-y-4 sm:space-y-5">
                    @method('PUT')
                    @csrf

                    {{-- TITLE --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium">Judul</label>
                        <input type="text" name="title" id="title" required

                            class="w-full p-3 border rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500"
                            autofocus value="{{ old('title', $post->title) }}">
                    </div>

                    {{-- SLUG --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium">Slug (Otomatis)</label>
                        <input type="text" name="slug" id="slug" readonly
                            class="w-full p-3 bg-gray-100 border rounded-lg" value="{{ old('slug', $post->slug) }}">
                    </div>

                    {{-- IMAGE --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium">Cover Image</label>
                        <input type="hidden" name="oldImage" value="{{ $post->image }}">

                        @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}"
                            class="w-full mb-3 rounded-lg sm:max-w-md img-preview">
                        @else
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c"
                            class="w-full mb-3 rounded-lg sm:max-w-md img-preview">
                        @endif

                        <input type="file" name="image" id="image" class="w-full p-3 border rounded-lg
                            @error('image') is-invalid @enderror" onchange="previewImage()">

                        @error('image')
                        <p class="mt-2 text-sm text-emerald-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- BODY --}}
                    <div>
                        <label for="body" class="block mb-2 text-sm font-medium">Body</label>
                        @error('body')
                        <p class="mb-2 text-sm text-emerald-500">{{ $message }}</p>
                        @enderror

                        <input id="body" type="hidden" name="body" value="{{ old('body', $post->body) }}">

                        <trix-editor input="body" class="min-h-[200px] sm:min-h-[300px]
                                   p-3 bg-white border border-gray-300 rounded-lg
                                   focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                        </trix-editor>
                    </div>

                    {{-- ACTION --}}
                    <div class="sticky bottom-0 flex gap-3 pt-4 mt-6 bg-white border-t border-gray-200">
                        <a href="/dashboard/posts"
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

    title.addEventListener('change', function() {
        fetch('/dashboard/posts/checkSlug?title=' + title.value)
            .then(res => res.json())
            .then(data => slug.value = data.slug);
    });

    document.addEventListener('trix-file-accept', function(e) {
        e.preventDefault();
    });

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
