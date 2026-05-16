<?php

namespace App\Http\Controllers;

use App\Models\Struktur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardStrukturController extends Controller
{
public function index()
{
    // Pastikan database punya kolom 'urutan' untuk mengatur hierarki
    $struktur = Struktur::orderBy('urutan', 'asc')->get();

    return view('dashboard.struktur.index', [
        'struktur' => $struktur,
        
        // LEVEL 1: Ambil 1 orang pertama (Kepala Desa/Ketua)
        'kepala' => $struktur->take(1),
        
        // LEVEL 2: Ambil 2 orang berikutnya (Sekretaris & Bendahara)
        'petinggi' => $struktur->skip(1)->take(2),
        
        // LEVEL 3: Ambil sisanya (Semua Staf)
        'staf' => $struktur->skip(3)
    ]);
}

    public function create()
    {
        return view('dashboard.struktur.create');
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer'
        ]);

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')->store('struktur-images');
        }

        Struktur::create($validatedData);

        return redirect('/dashboard/struktur-organisasi')
            ->with('success', 'Data struktur organisasi berhasil ditambahkan!');
    }

    public function show(Struktur $struktur)
    {
        return view('dashboard.struktur.show', [
            'struktur' => $struktur
        ]);
    }

    public function edit(Struktur $struktur)
    {
        return view('dashboard.struktur.edit', [
            'struktur' => $struktur
        ]);
    }

    public function update(Request $request, Struktur $struktur)
    {
        $rules = [
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer'
        ];

        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            // Hapus foto lama jika ada
            if ($request->oldImage) {
                Storage::delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('struktur-images');
        }

        // Gunakan update() langsung dari instance $struktur
        $struktur->update($validatedData);

        return redirect('/dashboard/struktur-organisasi')
            ->with('success', 'Data berhasil diperbarui!');
    }
    public function destroy(Struktur $struktur)
    {
        if ($struktur->image) {
            Storage::disk('public')->delete($struktur->image);
        }

        Struktur::destroy($struktur->id);


        return redirect('/dashboard/struktur-organisasi')
            ->with('success', 'Data struktur organisasi berhasil dihapus!');
    }

}