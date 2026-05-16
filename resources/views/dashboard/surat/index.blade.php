<x-admin-layout>
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center" data-aos="fade-down">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800">Manajemen Surat Digital</h2>
                <p class="text-sm font-medium text-gray-500">Kelola dan verifikasi permohonan surat warga Desa Indah</p>
            </div>
            <div class="flex gap-3">
                <span
                    class="inline-flex items-center px-4 py-2 text-sm font-bold text-blue-700 border border-blue-100 bg-blue-50 rounded-xl">
                    Total: {{ $suratMasuk->count() }} Permohonan
                </span>
            </div>
        </div>

        <div class="overflow-hidden border border-gray-100 shadow-sm bg-white/70 backdrop-blur-md rounded-3xl"
            data-aos="fade-up">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-[2px] font-bold">
                            <th class="px-8 py-5">Pemohon & ID</th>
                            <th class="px-8 py-5">Jenis Layanan</th>
                            <th class="px-8 py-5">Status</th>
                            <th class="px-8 py-5">Dokumen</th>
                            <th class="px-8 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($suratMasuk as $item)
                        <tr class="transition-all duration-200 hover:bg-blue-50/30">
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div
                                        class="flex items-center justify-center w-10 h-10 mr-4 font-bold text-blue-600 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100">
                                        {{ substr($item->user->name ?? 'W', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-800">
                                            {{ $item->user->name ?? 'Warga Anonim' }}</div>
                                        <div class="text-[11px] text-gray-400 font-mono italic">
                                            {{ $item->nomor_pengajuan }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-sm font-semibold text-gray-700 capitalize">{{ $item->jenis_surat }}
                                </div>
                                <div class="text-xs text-gray-400 truncate max-w-[150px]">{{ $item->keperluan }}</div>
                            </td>
                            <td class="px-8 py-5">
                                @php
                                $statusStyles = [
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'proses' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'ditolak' => 'bg-rose-100 text-rose-700 border-rose-200',
                                ];
                                $currentStyle = $statusStyles[$item->status] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span
                                    class="px-3 py-1 rounded-lg text-[10px] font-black uppercase border {{ $currentStyle }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <a href="{{ asset('storage/' . json_decode($item->dokumen_pendukung)->ktp) }}"
                                    target="_blank"
                                    class="flex items-center text-xs font-bold text-indigo-600 underline hover:text-indigo-800">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat KTP
                                </a>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="inline-flex overflow-hidden border border-gray-100 shadow-sm rounded-xl">
                                    <form action="{{ route('dashboard.surat.update', $item->id) }}" method="POST"
                                        class="flex">
                                        @csrf
                                        @method('PUT')

                                        <button type="submit" name="status" value="selesai"
                                            class="px-3 py-2 transition-colors bg-white border-r border-gray-100 hover:bg-emerald-50 text-emerald-600"
                                            title="Setujui">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>

                                        <button type="submit" name="status" value="ditolak"
                                            class="px-3 py-2 transition-colors bg-white hover:bg-rose-50 text-rose-600"
                                            title="Tolak">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
