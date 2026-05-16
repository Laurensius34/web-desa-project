<x-admin-layout>
    <main class="min-h-screen py-10 antialiased bg-slate-50">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Edit Home Page</h1>
                    <p class="mt-1 text-sm text-slate-500">Kelola tampilan visual dan informasi utama halaman depan
                        Anda.</p>
                </div>
                <a href="/dashboard/home"
                    class="items-center hidden px-4 py-2 text-sm font-medium transition-all bg-white border rounded-lg shadow-sm md:inline-flex text-slate-700 border-slate-300 hover:bg-slate-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <form method="POST" action="/dashboard/home" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-2xl">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-lg font-bold text-slate-800">Hero Section</h2>
                    </div>
                    <div class="p-8 space-y-8">

                        <div class="grid items-center grid-cols-1 gap-6 md:grid-cols-3">
                            <div class="space-y-1">
                                <label class="text-sm font-semibold text-slate-700">Brand Logo</label>
                                <p class="text-xs text-slate-500">Gunakan format PNG transparan untuk hasil terbaik.</p>
                            </div>
                            <div class="flex items-center space-x-6 md:col-span-2">
                                <div class="relative group">
                                    <img id="preview-logo_image"
                                        src="{{ $home->logo_image ? asset('storage/' . $home->logo_image) : 'https://via.placeholder.com/150' }}"
                                        class="object-cover w-24 h-24 p-1 transition-colors border-2 border-dashed rounded-full border-slate-300 group-hover:border-emerald-400">
                                </div>
                                <div class="flex-1">
                                    <p class="mb-3 text-xs text-gray-500">Ukuran Gambar maksimal 2 MB</p>
                                    <input type="file" name="logo_image" id="logo_image"
                                        class="block w-full text-sm transition-all text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100"
                                        onchange="previewImage(this, 'preview-logo_image')">
                                    @error('logo_image') <p class="mt-2 text-xs text-emerald-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        <div class="grid grid-cols-1 gap-6">
                            <div class="space-y-2">
                                <label for="hero_title" class="text-sm font-semibold text-slate-700">Hero Title</label>
                                <input type="text" name="hero_title" id="hero_title" value="{{ $home->hero_title }}"
                                    class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div class="space-y-2">
                                <label for="hero_subtitle" class="text-sm font-semibold text-slate-700">Hero
                                    Subtitle</label>
                                <textarea name="hero_subtitle" id="hero_subtitle" rows="3"
                                    class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $home->hero_subtitle }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="text-sm font-semibold text-slate-700">Hero Banner Image</label>
                            <div class="relative group">
                                <img id="preview-hero_image"
                                    src="{{ $home->hero_image ? asset('storage/' . $home->hero_image) : 'https://via.placeholder.com/1200x600' }}"
                                    class="object-cover w-full h-64 border shadow-inner rounded-2xl border-slate-200 bg-slate-100">
                                <div class="mt-4">
                                    <p class="mb-3 text-xs text-gray-500">Ukuran Gambar maksimal 3 MB</p>
                                    <input type="file" name="hero_image" id="hero_image"
                                        class="block w-full text-sm transition-all text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800"
                                        onchange="previewImage(this, 'preview-hero_image')">
                                </div>
                            </div>
                            @error('hero_image') <p class="text-xs text-emerald-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-2xl">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-lg font-bold text-slate-800">About Section</h2>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="space-y-2">
                            <label for="about_text" class="text-sm font-semibold text-slate-700">About
                                Description</label>
                            <textarea name="about_text" id="about_text" rows="5"
                                class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $home->about_text }}</textarea>
                        </div>

                        <div class="space-y-3">
                            <label class="text-sm font-semibold text-slate-700">About Image</label>
                            <img id="preview-about_image"
                                src="{{ $home->about_image ? asset('storage/' . $home->about_image) : 'https://via.placeholder.com/800x400' }}"
                                class="object-cover w-full h-64 border rounded-2xl border-slate-200 bg-slate-100">
                            <p class="text-xs text-gray-500">Ukuran Gambar maksimal 3 MB</p>
                            <input type="file" name="about_image" id="about_image"
                                class="block w-full text-sm transition-all text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800"
                                onchange="previewImage(this, 'preview-about_image')">
                            @error('about_image') <p class="text-xs text-emerald-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>


                <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-2xl">
                    <div class="p-8 space-y-6">
                        <div class="space-y-2">
                            <label for="address" class="text-sm font-semibold text-slate-700">Alamat</label>
                            <input type="text" name="address" id="address" value="{{ $home->address }}"
                                class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>

                        <div class="space-y-2">
                            <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
                            <input type="text" name="email" id="email" value="{{ $home->email }}"
                                class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>

                        <div class="space-y-2">
                            <label for="contact" class="text-sm font-semibold text-slate-700">Kontak</label>
                            <input type="text" name="contact" id="contact" value="{{ $home->contact }}"
                                class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                {{-- SECTION SOCIAL MEDIA & MAPS --}}
                <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-2xl">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-lg font-bold text-slate-800">Social Media, Luas Wilayah & Maps</h2>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            {{-- Instagram --}}
                            <div class="space-y-2">
                                <label for="instagram_link" class="text-sm font-semibold text-slate-700">Instagram
                                    Link</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <span class="text-slate-400"><i class="fab fa-instagram"></i></span>
                                    </div>
                                    <input type="url" name="instagram_link" id="instagram_link"
                                        value="{{ $home->instagram_link }}" placeholder="https://instagram.com/username"
                                        class="w-full px-4 py-3 pl-10 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                                @error('instagram_link') <p class="text-xs text-emerald-500">{{ $message }}</p> @enderror
                            </div>

                            {{-- TikTok --}}
                            <div class="space-y-2">
                                <label for="tiktok_link" class="text-sm font-semibold text-slate-700">TikTok
                                    Link</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <span class="text-slate-400"><i class="fab fa-tiktok"></i></span>
                                    </div>
                                    <input type="url" name="tiktok_link" id="tiktok_link"
                                        value="{{ $home->tiktok_link }}" placeholder="https://tiktok.com/@username"
                                        class="w-full px-4 py-3 pl-10 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            {{-- Facebook --}}
                            <div class="space-y-2">
                                <label for="facebook_link" class="text-sm font-semibold text-slate-700">Facebook
                                    Link</label>
                                <input type="url" name="facebook_link" id="facebook_link"
                                    value="{{ $home->facebook_link }}"
                                    class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            {{-- Twitter/X --}}
                            <div class="space-y-2">
                                <label for="twitter_link" class="text-sm font-semibold text-slate-700">Twitter / X
                                    Link</label>
                                <input type="url" name="twitter_link" id="twitter_link"
                                    value="{{ $home->twitter_link }}"
                                    class="w-full px-4 py-3 transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>

                        {{-- TAMBAHAN: Input Luas Wilayah --}}
                        <div class="p-4 border border-blue-100 bg-blue-50/30 rounded-2xl">
                            <div class="space-y-2">
                                <label for="luas_wilayah" class="text-sm font-semibold text-slate-700">Luas Wilayah
                                    (Hektar/Ha)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <span class="text-slate-400"><i class="fas fa-map-marked-alt"></i></span>
                                    </div>
                                    <input type="number" step="0.01" name="luas_wilayah" id="luas_wilayah"
                                        value="{{ $home->luas_wilayah }}" placeholder="Contoh: 1240.50"
                                        class="w-full px-4 py-3 pl-10 transition-all bg-white border outline-none border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                        
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-500">*Gunakan titik (.) untuk desimal</p>
                                @error('luas_wilayah') <p class="text-xs text-emerald-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- Google Maps --}}
                        <div class="space-y-2">
                            <label for="google_maps_iframe" class="text-sm font-semibold text-slate-700">Google Maps
                                Embed Code</label>
                            <p class="text-xs text-slate-500">Buka Google Maps > Share > Embed a map > Copy HTML
                                <code>&lt;iframe&gt;</code> nya saja.</p>
                            <textarea name="google_maps_iframe" id="google_maps_iframe" rows="4"
                                placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>'
                                class="w-full px-4 py-3 font-mono text-sm transition-all border outline-none bg-slate-50 border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $home->google_maps_iframe }}</textarea>

                            @if($home->google_maps_iframe)
                            <div class="mt-4 overflow-hidden border rounded-xl border-slate-200">
                                <div class="px-4 py-2 text-xs font-semibold border-b bg-slate-50 text-slate-600">Preview
                                    Map:</div>
                                <div class="aspect-video">
                                    {!! $home->google_maps_iframe !!}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div
                    class="sticky z-10 flex items-center justify-end gap-4 p-4 mt-12 border shadow-xl bottom-6 bg-white/80 backdrop-blur-md border-slate-200 rounded-2xl">
                    <a href="/dashboard/home"
                        class="px-6 py-3 text-sm font-bold transition-colors text-slate-600 hover:text-slate-800">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-10 py-3 font-bold text-white transition-all transform shadow-lg bg-emerald-600 rounded-xl shadow-emerald-200 hover:bg-emerald-700 hover:shadow-emerald-300 active:scale-95">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </main>

    @if ($errors->any())
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const firstError = document.querySelector('.text-emerald-500');
        if (firstError) {
            firstError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });
    </script>
    @endif

    <script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.add('animate-pulse');
                setTimeout(() => preview.classList.remove('animate-pulse'), 500);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</x-admin-layout>
