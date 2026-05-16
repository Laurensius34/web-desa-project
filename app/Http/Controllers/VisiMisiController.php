<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    // Halaman List/Tampilan
    public function index()
    {
        $content = VisiMisi::first();
        return view('dashboard.visimisi.index', compact('content'));
    }

    // Halaman Form Edit
    public function edit()
    {
        $content = VisiMisi::first();
        return view('dashboard.visimisi.edit', compact('content'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        // Menggunakan updateOrCreate supaya jika tabel kosong tidak error (otomatis buat baru)
        VisiMisi::updateOrCreate(
            ['id' => 1], // Cari ID 1
            [
                'visi' => $request->visi,
                'misi' => $request->misi,
            ]
        );

        return redirect('/dashboard/visimisi')->with('success', 'Visi & Misi berhasil diperbarui!');
    }
}
