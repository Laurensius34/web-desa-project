<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Population extends Model
{
    // Cukup ini saja, hapus fungsi boot() di bawahnya
    protected $fillable = ['nik', 'nama', 'jenis_kelamin', 'dusun', 'kategori_usia'];
}