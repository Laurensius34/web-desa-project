<?php

namespace App\Imports;

use App\Models\Population;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PopulationImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['nama'])) {
            return null;
        }

        return new Population([
            'nama'           => $row['nama'],
            'nik'            => $row['nik'],
            'jenis_kelamin'  => strtoupper(trim($row['jenis_kelamin'])), // Pastikan L/P besar
            'dusun'          => $row['dusun'],
            'kategori_usia'  => $this->transformKategori($row['kategori_usia']),
        ]);
    }

    private function transformKategori($val)
    {
        // Ubah jadi huruf kecil dan hapus spasi
        $val = strtolower(trim($val));

        // Pemetaan agar sesuai dengan Enum Migration: ['bayi', 'anak', 'remaja', 'dewasa', 'lansia']
        if (str_contains($val, 'anak'))  return 'anak';
        if (str_contains($val, 'remaja')) return 'remaja';
        if (str_contains($val, 'dewasa')) return 'dewasa';
        if (str_contains($val, 'lansia')) return 'lansia';
        if (str_contains($val, 'tua'))    return 'lansia';
        
        return 'bayi'; // Default terakhir jika tidak ada yang cocok
    }
}