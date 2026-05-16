<?php
namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\HomeContent;
use App\Models\Pengumuman;
use App\Models\Population;
use App\Models\Post;
use App\Models\Struktur;
use App\Models\VisiMisi;

class HomeController extends Controller
{
    public function index()
    {
        // === POST ===
        $postHero = Post::latest()->first();
        $postGrid = Post::latest()
            ->skip(1)
            ->take(3)
            ->get();

        // === PENGUMUMAN ===
        $pengumumanGrid = Pengumuman::latest()->take(4)->get();

        $struktur = Struktur::orderBy('urutan', 'asc')->get();
        $home     = HomeContent::firstOrCreate();
        $content  = VisiMisi::first();

        $totalPenduduk = Population::count();

        // Data untuk Chart Gender
        $genderData = [
            'L' => Population::where('jenis_kelamin', 'L')->count(),
            'P' => Population::where('jenis_kelamin', 'P')->count(),
        ];

        // Data untuk Chart Usia
        $ageData = [
            'bayi'   => Population::where('kategori_usia', 'bayi')->count(),
            'anak'   => Population::where('kategori_usia', 'anak')->count(),
            'remaja' => Population::where('kategori_usia', 'remaja')->count(),
            'dewasa' => Population::where('kategori_usia', 'dewasa')->count(),
            'lansia' => Population::where('kategori_usia', 'lansia')->count(),
        ];

        $galery = Galery::latest()->get();

        return view('index', [
            'postHero'       => $postHero,
            'postGrid'       => $postGrid,
            'pengumumanGrid' => $pengumumanGrid,
            'kepala'         => $struktur->take(1),
            'petinggi'       => $struktur->skip(1)->take(2),
            'staf'           => $struktur->skip(3),
            'home'           => $home,
            'content'        => $content,
            'totalPenduduk'  => $totalPenduduk,
            'genderData'     => $genderData,
            'ageData'        => $ageData,
            'galeries'       => $galery,

        ]);

    }

    public function showPengumuman($slug)
    {
        $pengumuman = Pengumuman::where('slug', $slug)->firstOrFail();
        return view('detailPengumuman', compact('pengumuman'));
    }

    public function showPost($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('post', compact('post'));
    }

}