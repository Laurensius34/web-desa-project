<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use \Cviebrock\EloquentSluggable\Services\SlugService;

class DashboardPengumumanController extends Controller
{
    /**
     * Tampilkan semua pengumuman.
     */
    public function index()
    {
        return view('dashboard.pengumuman.index', [
            // Gunakan latest() agar pengumuman terbaru ada di urutan teratas
            'pengumumans' => Pengumuman::where('author_id', auth()->user()->id)->latest()->get(),
        ]);
    }

    /**
     * Form tambah pengumuman.
     */
    public function create()
    {
        return view('dashboard.pengumuman.create');
    }

    /**
     * Simpan pengumuman baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'    => 'required|max:255',
            'slug'     => 'required|unique:pengumumen,slug',
            'body'     => 'required',
            'start_at' => 'required|date',
            'end_at'   => 'nullable|date|after:start_at',
            'days'     => 'nullable|array',
        ]);

        // Logika "Sampai Selesai": Jika checkbox dicentang, abaikan input end_at
        if ($request->has('is_until_finish')) {
            $validatedData['end_at'] = null;
        }

        $validatedData['author_id'] = auth()->user()->id;
        $validatedData['excerpt']   = Str::limit(strip_tags($request->body), 200);

        Pengumuman::create($validatedData);

        return redirect('/dashboard/pengumuman')->with('success', 'New pengumuman has been added!');
    }

    /**
     * Tampilkan detail pengumuman.
     */
    public function show(Pengumuman $pengumuman)
    {
        return view('dashboard.pengumuman.show', [
            'pengumuman' => $pengumuman,
        ]);
    }

    /**
     * Form edit pengumuman.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('dashboard.pengumuman.edit', [
            'pengumuman' => $pengumuman,
        ]);
    }

    /**
     * Update pengumuman.
     */
    public function update(Request $request, Pengumuman $pengumuman)
{
    $rules = [
        'title'    => 'required|max:255',
        'body'     => 'required',
        'start_at' => 'required|date',
        'end_at'   => 'nullable|date|after:start_at',
        'days'     => 'nullable|array',
    ];

    if ($request->slug != $pengumuman->slug) {
        $rules['slug'] = 'required|unique:pengumumen,slug';
    }

    $validatedData = $request->validate($rules);

    if ($request->has('is_until_finish')) {
        $validatedData['end_at'] = null;
    }

    $validatedData['author_id'] = auth()->user()->id;
    $validatedData['excerpt']   = Str::limit(strip_tags($request->body), 200);


    $pengumuman->update($validatedData);

    return redirect('/dashboard/pengumuman')->with('success', 'Pengumuman has been updated!');
}


    /**
     * Hapus pengumuman.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        // Langsung delete dari object-nya
        $pengumuman->delete();

        return redirect('/dashboard/pengumuman')->with('success', 'Pengumuman has been deleted!');
    }

    /**
     * Fungsi Ajax untuk membuat slug otomatis.
     */
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Pengumuman::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }
}