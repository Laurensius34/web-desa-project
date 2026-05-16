<?php
namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengajuanSuratController extends Controller
{
    public function index()
    {
        return view('layanan.index');
    }


    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'jenis_surat' => 'required',
            'file_ktp'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keperluan'   => 'required|string|min:5',
        ]);

        $path = null;
        if ($request->hasFile('file_ktp')) {
            // Simpan ke folder public/dokumen_surat agar sesuai dengan view admin kamu
            $path = $request->file('file_ktp')->store('dokumen_surat', 'public');
        }

        // Format dokumen agar bisa dibaca oleh json_decode di view admin
        $dokumen_json = json_encode([
            'ktp' => $path,
        ]);

        // Simpan ke Database
        PengajuanSurat::create([
            'nomor_pengajuan'   => 'SRT-' . strtoupper(Str::random(6)), // Tambahkan nomor surat
            'user_id'           => auth()->id(),
            'jenis_surat'       => $request->jenis_surat,
            'keperluan'         => $request->keperluan,
            'dokumen_pendukung' => $dokumen_json, // Simpan ke kolom dokumen_pendukung sesuai view admin
            'status'            => 'pending',
        ]);

        return redirect()->back()->with('success', 'Pengajuan surat Anda berhasil dikirim!');
    }

    public function userIndex()
{
    // Ambil data pengajuan milik user yang login, urutkan dari yang terbaru
    $riwayatSurat = PengajuanSurat::where('user_id', auth()->id())
                    ->latest()
                    ->get();

    return view('surat.user-index', compact('riwayatSurat'));
}

public function pantau(Request $request)
{
    $request->validate([
        'nomor' => 'required',
        'nik'   => 'required', // Pastikan kamu simpan NIK saat warga ngisi form
    ]);

    $surat = \App\Models\PengajuanSurat::where('nomor_pengajuan', $request->nomor)
        ->where('nik', $request->nik) // Verifikasi ganda
        ->first();

    if (! $surat) {
        return redirect()->back()->with('error', 'Data tidak ditemukan atau NIK salah!');
    }

    return view('surat.detail-pantau', compact('surat'));
}

}
