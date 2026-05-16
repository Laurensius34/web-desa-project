<?php

// app/Http/Controllers/PopulationController.php
namespace App\Http\Controllers;

use App\Models\Population;
use App\Imports\PopulationImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PopulationController extends Controller
{
    public function index()
    {
        $data = [
            'total' => Population::count(),
            'gender' => [
                'L' => Population::where('jenis_kelamin', 'L')->count(),
                'P' => Population::where('jenis_kelamin', 'P')->count(),
            ],
            'kategori' => [
                'bayi' => Population::where('kategori_usia', 'bayi')->count(),
                'anak' => Population::where('kategori_usia', 'anak')->count(),
                'remaja' => Population::where('kategori_usia', 'remaja')->count(),
                'dewasa' => Population::where('kategori_usia', 'dewasa')->count(),
                'lansia' => Population::where('kategori_usia', 'lansia')->count(),
            ],
            'list' => Population::latest()->simplePaginate(20)
        ];

        return view('dashboard.population.index', $data);
    }

public function import(Request $request)
{
    // 1. Validasi Keamanan: Pastikan file wajib Excel dan max 2MB
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    try {
        Excel::import(new PopulationImport, $request->file('file'));
        return back()->with('success', 'Data berhasil diimport!');
    } catch (\Exception $e) {
        // Jika format kolom Excel salah, aplikasi tidak akan crash
        return back()->with('error', 'Gagal import! Pastikan format kolom Excel sudah benar.');
    }
}
}
