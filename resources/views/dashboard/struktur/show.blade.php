<x-admin-layout>
    <main class="min-h-screen py-6 bg-gray-100">
        <div class="container px-3 mx-auto">

            <article class="max-w-3xl p-6 mx-auto bg-white shadow rounded-2xl">

                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ asset('storage/' . $struktur->image) }}" class="object-cover w-24 h-24 rounded-full">
                    <div>
                        <h1 class="text-xl font-bold">{{ $struktur->nama }}</h1>
                        <p class="text-gray-500">{{ $struktur->jabatan }}</p>
                    </div>
                </div>

                <p class="leading-relaxed text-gray-700">
                    {{ $struktur->deskripsi }}
                </p>

                <div class="flex gap-3 mt-6">
                    <a href="/dashboard/struktur-organisasi" class="px-4 py-2 text-white bg-gray-500 rounded-lg">
                        Back
                    </a>
                    <a href="/dashboard/struktur-organisasi/{{ $struktur->id }}/edit"
                        class="px-4 py-2 text-white bg-yellow-500 rounded-lg">
                        Edit
                    </a>
                </div>

            </article>
        </div>
    </main>
</x-admin-layout>