<?php

namespace App\Http\Controllers;

use App\Models\HomeContent;
use App\Models\Pengumuman;


class PengumumanController extends Controller
{
    public function index()
    {
        $home = HomeContent::firstOrCreate();

        $heroPengumuman = Pengumuman::latest()->first();

        // Grid = postingan lain (6 per halaman, tanpa hero)
        $pengumuman = Pengumuman::latest()
            ->skip(1)
            ->paginate(6);

        return view('pengumuman', compact('home', 'heroPengumuman', 'pengumuman'));
    }


}