<x-admin-layout>
    <main class="min-h-screen py-8 antialiased bg-slate-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="mb-8">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Ringkasan Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Selamat datang kembali! Berikut adalah statistik aktivitas
                    website Anda hari ini.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">

                <div class="grid grid-cols-1 gap-6">
                    <div
                        class="relative p-6 overflow-hidden transition-all bg-white border shadow-sm group border-slate-200 rounded-3xl hover:shadow-xl hover:-translate-y-1">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex items-center justify-between mb-4">
                                <span class="p-2 text-emerald-600 bg-emerald-50 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4" />
                                    </svg>
                                </span>
                                <span
                                    class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Total
                                    Post</span>
                            </div>
                            <div class="mt-auto">
                                <div class="text-4xl font-black text-slate-900 counter" data-target="{{ $totalPosts }}">
                                    0</div>
                                <p class="mt-1 text-xs italic text-slate-400">Postingan terpublikasi</p>
                            </div>
                        </div>
                        <div
                            class="absolute top-0 right-0 -mt-4 -mr-4 text-emerald-50 opacity-[0.05] group-hover:opacity-[0.08] transition-opacity">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4" />
                            </svg>
                        </div>
                    </div>

                    <div
                        class="relative p-6 overflow-hidden transition-all bg-white border shadow-sm group border-slate-200 rounded-3xl hover:shadow-xl hover:-translate-y-1">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex items-center justify-between mb-4">
                                <span class="p-2 text-emerald-600 bg-emerald-50 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                    </svg>
                                </span>
                                <span
                                    class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Pengumuman</span>
                            </div>
                            <div class="mt-auto">
                                <div class="text-4xl font-black text-slate-900 counter"
                                    data-target="{{ $totalPengumuman }}">0</div>
                                <p class="mt-1 text-xs italic text-slate-400">Informasi penting aktif</p>
                            </div>
                        </div>
                        <div
                            class="absolute top-0 right-0 -mt-4 -mr-4 text-emerald-50 opacity-[0.05] group-hover:opacity-[0.08] transition-opacity">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border shadow-sm border-slate-200 md:col-span-2 rounded-3xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold tracking-tighter uppercase text-slate-800">Analisis Aktivitas 7
                            Hari Terakhir</h3>
                        <div class="flex items-center gap-2">
                            <span class="flex items-center gap-1 text-[10px] font-bold text-slate-400"><span
                                    class="w-2 h-2 rounded-full bg-emerald-500"></span> POST</span>
                            <span class="flex items-center gap-1 text-[10px] font-bold text-slate-400"><span
                                    class="w-2 h-2 rounded-full bg-slate-300"></span> INFO</span>
                        </div>
                    </div>
                    <div class="relative w-full h-64">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">

                <div>
                    <div class="flex items-center justify-between px-2 mb-4">
                        <h3 class="flex items-center gap-2 font-extrabold tracking-tight text-slate-800">
                            Postingan Terbaru
                            <span class="px-2 py-0.5 text-[10px] bg-emerald-100 text-emerald-600 rounded-lg">New</span>
                        </h3>
                        <a href="/dashboard/posts" class="text-xs font-bold text-emerald-600 hover:underline">Lihat
                            Semua</a>
                    </div>
                    <div class="space-y-3">
                        @foreach ($recentPosts as $post)
                        <a href="/dashboard/posts/{{ $post->slug }}"
                            class="block p-4 transition-all bg-white border shadow-sm group border-slate-100 rounded-2xl hover:border-emerald-200 hover:shadow-md active:scale-95">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <div
                                        class="text-sm font-bold truncate transition-colors text-slate-800 group-hover:text-emerald-600">
                                        {{ $post->title }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span
                                            class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{{ $post->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div
                                    class="p-1 ml-4 transition-all rounded-lg bg-slate-50 text-slate-300 group-hover:text-emerald-500 group-hover:bg-emerald-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between px-2 mb-4">
                        <h3 class="flex items-center gap-2 font-extrabold tracking-tight text-slate-800">
                            Pengumuman Terkini
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        </h3>
                        <a href="/dashboard/pengumuman" class="text-xs font-bold text-emerald-600 hover:underline">Lihat
                            Semua</a>
                    </div>
                    <div class="space-y-3">
                        @foreach ($recentAnnouncements as $item)
                        <a href="/dashboard/pengumuman/{{ $item->slug }}"
                            class="block p-4 transition-all bg-white border shadow-sm group border-slate-100 rounded-2xl hover:border-emerald-200 hover:shadow-md active:scale-95">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <div
                                        class="text-sm font-bold truncate transition-colors text-slate-800 group-hover:text-emerald-600">
                                        {{ $item->title }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span
                                            class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{{ $item->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div
                                    class="p-1 ml-4 transition-all rounded-lg bg-slate-50 text-slate-300 group-hover:text-emerald-500 group-hover:bg-emerald-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('activityChart').getContext('2d');
    const data = @json($chartData);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Post',
                data: data.post,
                backgroundColor: '#ef4444',
                borderRadius: 8,
                barThickness: 12,
            }, {
                label: 'Pengumuman',
                data: data.pengumuman,
                backgroundColor: '#e2e8f0',
                borderRadius: 8,
                barThickness: 12,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 10
                        },
                        color: '#94a3b8'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 10
                        },
                        color: '#94a3b8'
                    }
                }
            }
        }
    });

    // Counter Animation
    document.addEventListener("DOMContentLoaded", () => {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            let count = 0;
            const inc = target / 50;
            const updateCount = () => {
                if (count < target) {
                    count += inc;
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    });
    </script>
</x-admin-layout>
