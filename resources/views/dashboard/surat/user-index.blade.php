<x-layout>
    <div class="min-h-screen px-4 py-12 bg-gray-50 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8 text-center" data-aos="fade-down">
                <h2 class="text-3xl font-extrabold text-gray-800">Status Pengajuan Anda</h2>
                <p class="text-gray-500">Pantau proses surat Anda secara real-time</p>
            </div>

            <div class="grid gap-6">
                @forelse($riwayatSurat as $surat)
                <div class="p-6 transition-all bg-white border border-white shadow-sm rounded-3xl hover:shadow-md" data-aos="fade-up">
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-2xl {{ $surat->status == 'selesai' ? 'bg-emerald-100 text-emerald-600' : 'bg-blue-100 text-blue-600' }}">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 capitalize">{{ $surat->jenis_surat }}</h3>
                                <p class="font-mono text-xs text-gray-400">{{ $surat->nomor_pengajuan }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            @php
                                $badge = [
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'proses'  => 'bg-blue-100 text-blue-700',
                                    'selesai' => 'bg-emerald-100 text-emerald-700',
                                    'ditolak' => 'bg-rose-100 text-rose-700',
                                ][$surat->status] ?? 'bg-gray-100';
                            @endphp
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $badge }}">
                                {{ $surat->status }}
                            </span>
                        </div>
                    </div>

                    @if($surat->status == 'ditolak')
                        <div class="p-3 mt-4 text-sm rounded-xl bg-rose-50 text-rose-600">
                            <strong>Catatan:</strong> Mohon periksa kembali kelengkapan berkas Anda.
                        </div>
                    @endif
                </div>
                @empty
                <div class="py-20 text-center bg-white shadow-sm rounded-3xl">
                    <p class="text-gray-400">Anda belum memiliki riwayat pengajuan surat.</p>
                    <a href="{{ route('surat.index') }}" class="inline-block mt-4 font-bold underline text-emerald-500">Ajukan Sekarang</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
