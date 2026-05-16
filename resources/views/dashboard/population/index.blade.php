<x-admin-layout>
    <style>
    [x-cloak] { display: none !important; }
</style>

    <div class="min-h-screen py-12 bg-slate-50" x-data="{ openImport: false }">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="flex flex-col justify-between mb-8 md:flex-row md:items-center">
                <div>
                    <h2 class="text-3xl font-black tracking-tight text-slate-900">Visualisasi Data Desa</h2>
                    <p class="text-slate-500">Analisis demografi kependudukan secara real-time.</p>
                </div>
                <button @click="openImport = true" class="inline-flex items-center px-6 py-3 mt-4 text-sm font-bold text-white transition shadow-lg bg-emerald-600 md:mt-0 rounded-xl hover:bg-emerald-700 shadow-emerald-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import Data Excel
                </button>
            </div>

            <div class="grid grid-cols-1 gap-6 mb-10 md:grid-cols-3">
                <div class="p-8 text-white shadow-xl bg-gradient-to-br from-emerald-600 to-blue-700 rounded-3xl shadow-blue-200">
                    <p class="text-xs font-medium tracking-wider text-blue-100 uppercase">Total Penduduk</p>
                    <h3 class="mt-2 text-5xl font-black">{{ number_format($total) }} <span class="text-xl font-normal opacity-70">Jiwa</span></h3>
                </div>

                <div class="p-8 bg-white border shadow-sm rounded-3xl border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <span class="p-3 text-emerald-600 bg-pink-50 rounded-2xl"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a4 4 0 00-4 4v1h8V6a4 4 0 00-4-4zm-4 7a3 3 0 00-3 3v5a1 1 0 001 1h12a1 1 0 001-1v-5a3 3 0 00-3-3H6z"/></svg></span>
                        <span class="text-xs font-bold text-slate-400">Perempuan</span>
                    </div>
                    <h4 class="text-3xl font-black text-slate-800">{{ number_format(($gender['P'] / max($total, 1)) * 100, 1) }}%</h4>
                    <p class="text-sm text-slate-500">{{ number_format($gender['P']) }} Jiwa</p>
                </div>

                <div class="p-8 bg-white border shadow-sm rounded-3xl border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <span class="p-3 text-gray-600 bg-emerald-50 rounded-2xl"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg></span>
                        <span class="text-xs font-bold text-slate-400">Laki-laki</span>
                    </div>
                    <h4 class="text-3xl font-black text-slate-800">{{ number_format(($gender['L'] / max($total, 1)) * 100, 1) }}%</h4>
                    <p class="text-sm text-slate-500">{{ number_format($gender['L']) }} Jiwa</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 mb-10 lg:grid-cols-2">
                <div class="p-8 bg-white border shadow-sm rounded-3xl border-slate-100">
                    <h3 class="flex items-center mb-6 text-lg font-bold text-slate-800">
                        <span class="w-3 h-3 mr-3 rounded-full bg-emerald-600"></span> Distribusi Kelompok Usia
                    </h3>
                    <div class="h-80"><canvas id="chartUsia"></canvas></div>
                </div>
                <div class="p-8 bg-white border shadow-sm rounded-3xl border-slate-100">
                    <h3 class="flex items-center mb-6 text-lg font-bold text-slate-800">
                        <span class="w-3 h-3 mr-3 rounded-full bg-emerald-500"></span> Perbandingan Gender
                    </h3>
                    <div class="h-80"><canvas id="chartGender"></canvas></div>
                </div>
            </div>

            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-100">
                <div class="px-8 py-6 border-b border-slate-50">
                    <h3 class="text-lg font-bold text-slate-800">Daftar Detail Penduduk</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="text-xs tracking-widest uppercase bg-slate-50/50 text-slate-400">
                            <tr>
                                <th class="px-8 py-4">Nama / NIK</th>
                                <th class="px-8 py-4 text-center">Gender</th>
                                <th class="px-8 py-4 text-center">Kategori</th>
                                <th class="px-8 py-4">Dusun</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($list as $p)
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-8 py-4">
                                    <p class="font-bold text-slate-800">{{ $p->nama }}</p>
                                    <p class="font-mono text-xs text-slate-400">{{ $p->nik }}</p>
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $p->jenis_kelamin == 'L' ? 'bg-emerald-100 text-emerald-700' : 'bg-pink-100 text-pink-700' }}">
                                        {{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <span class="px-3 py-1 text-xs font-medium rounded-lg bg-slate-100 text-slate-600">{{ ucfirst($p->kategori_usia) }}</span>
                                </td>
                                <td class="px-8 py-4 text-sm italic text-slate-500">Dusun {{ $p->dusun ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-8 py-10 italic text-center text-slate-400">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-6 bg-slate-50/30">{{ $list->links() }}</div>
            </div>
        </div>

        <div x-show="openImport" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" @click="openImport = false"></div>
            <div class="relative w-full max-w-md p-8 bg-white shadow-2xl rounded-3xl">
                <h3 class="mb-2 text-xl font-black text-slate-900">Upload Data Excel</h3>
                <p class="mb-6 text-sm text-slate-500">Gunakan format .xlsx yang sudah ditentukan.</p>
                
                <form action="{{ route('population.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-6 transition border-2 border-dashed border-slate-200 rounded-2xl hover:border-emerald-400">
                        <input type="file" name="file" class="block w-full text-xs cursor-pointer text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" required>
                    </div>
                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('population.index') }}" class="flex items-center px-5 py-2 text-sm font-bold text-slate-400 hover:text-slate-600">Batal</a>
                        <button type="submit" class="px-8 py-2 text-sm font-bold text-white shadow-lg bg-emerald-600 rounded-xl hover:bg-emerald-700 shadow-emerald-100">Mulai Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ageData = @json(array_values($kategori ?? []));
            const ageLabels = @json(array_keys($kategori ?? []));

            new Chart(document.getElementById('chartUsia'), {
                type: 'bar',
                data: {
                    labels: ageLabels.map(l => l.toUpperCase()),
                    datasets: [{ label: 'Jiwa', data: ageData, backgroundColor: '#059669', borderRadius: 10 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });

            new Chart(document.getElementById('chartGender'), {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{ data: [{{ $gender['L'] }}, {{ $gender['P'] }}], backgroundColor: ['#0f172a', '#059669'], borderWidth: 0 }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '70%' }
            });
        });
    </script>
</x-admin-layout>