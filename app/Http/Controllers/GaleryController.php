<?php
namespace App\Http\Controllers;

use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleryController extends Controller
{
    public function index()
    {
        return view('dashboard.galery.index', [
            'galeries' => Galery::latest()->get(), // Menggunakan latest() agar yang terbaru di atas
        ]);
    }

    public function create()
    {
        return view('dashboard.galery.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|file|max:2048', // Diwajibkan (required) untuk data baru
        ]);

        if ($request->file('image')) {
            // Menyimpan gambar ke folder 'galeri-images' di disk 'public'
            $validatedData['image'] = $request->file('image')->store('galeri-images', 'public');
        }

        Galery::create($validatedData);

        return redirect('/dashboard/galery')->with('success', 'New gallery has been added!');
    }

    public function show(Galery $galery)
    {
        return view('dashboard.galery.show', [
            'galery' => $galery,
        ]);
    }

    public function edit(Galery $galery)
    {
        return view('dashboard.galery.edit', [
            'galery' => $galery,
        ]);
    }

    public function update(Request $request, Galery $galery)
    {
        $rules = [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'image|file|max:2048',
        ];

        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            // Hapus gambar lama jika ada gambar baru yang diupload
            if ($galery->image) {
                Storage::disk('public')->delete($galery->image);
            }
            // Simpan gambar baru
            $validatedData['image'] = $request->file('image')->store('galeri-images', 'public');
        }

        $galery->update($validatedData);

        return redirect('/dashboard/galery')->with('success', 'Gallery has been updated!');
    }

    public function destroy(Galery $galery)
    {
        // Hapus file gambar dari storage sebelum menghapus record dari database
        if ($galery->image) {
            Storage::disk('public')->delete($galery->image);
        }

        $galery->delete();

        return redirect('/dashboard/galery')->with('success', 'Gallery has been deleted!');
    }
}