<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Struktur extends Model
{
    protected $table = 'struktur_organisasi';
    protected $fillable = ['nama', 'jabatan', 'image', 'deskripsi', 'urutan'];

}