<x-admin-layout>
    <main class="min-h-screen py-6 text-gray-900 bg-gray-100 sm:py-10">
        <div class="container px-3 mx-auto sm:px-4">
            <article class="max-w-4xl mx-auto overflow-hidden bg-white shadow-lg rounded-2xl">

                <div class="p-4 sm:p-8">

                    {{-- Author --}}
                    <address class="flex items-center mb-4 not-italic sm:mb-6">
                        <div>
                            <p class="text-xs text-gray-500 sm:text-sm">Penulis</p>
                            <p class="block text-base font-semibold text-gray-900 sm:text-lg">
                                {{ $post->author->name }}
                            </p>
                        </div>
                    </address>

                    {{-- Image --}}
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Postingan"
                            class="object-cover w-full h-48 mb-4 sm:h-64 sm:mb-6 rounded-xl">
                    @else
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c" alt="Lingkungan Gedung"
                            class="object-cover w-full h-48 mb-4 sm:h-64 sm:mb-6 rounded-xl">
                    @endif

                    {{-- Title --}}
                    <h1
                        class="mb-4 text-2xl font-extrabold leading-snug text-gray-900 sm:mb-6 sm:text-4xl sm:leading-tight">
                        {{ $post->title }}
                    </h1>

                    {{-- Actions (sticky) --}}
                    <div
                        class="sticky top-0 z-10 flex flex-wrap gap-2 py-3 mb-6 border-b border-gray-200 sm:gap-3 sm:mb-8 bg-white/90 backdrop-blur">

                        <a href="/dashboard/posts"
                            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition bg-green-600 rounded-lg shadow-sm sm:px-4 sm:text-sm hover:bg-green-700">
                            Back
                        </a>

                        <a href="/dashboard/posts/{{ $post->slug }}/edit"
                            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition bg-yellow-500 rounded-lg shadow-sm sm:px-4 sm:text-sm hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="/dashboard/posts/{{ $post->slug }}" method="POST" class="inline">
                            @csrf
                            @method('delete')
                            <button onclick="return confirm('Yakin ingin menghapus?')"
                                class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition bg-red-600 rounded-lg shadow-sm sm:px-4 sm:text-sm hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </div>

                    {{-- Body --}}
                    <div class="leading-relaxed prose-sm prose text-gray-700 sm:prose-lg max-w-none">
                        {!! $post->body !!}
                    </div>

                </div>
            </article>
        </div>
    </main>
</x-admin-layout>
