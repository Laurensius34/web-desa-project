<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardPengajuanSuratController;
use App\Http\Controllers\DashboardPengumumanController;
use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\DashboardStrukturController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\HomeContentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PopulationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\VisiMisiController;
use App\Models\Galery;
use App\Models\HomeContent;
use App\Models\Pengumuman;
use App\Models\Population;
use App\Models\Post;
use App\Models\Struktur;
use App\Models\VisiMisi;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'index']);
Route::get('/detailPengumuman/{slug}', [HomeController::class, 'showPengumuman']);
Route::get('/post/{slug}', [HomeController::class, 'showPost']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/pengumuman', [PengumumanController::class, 'index']);





Route::get('/login', [LoginController::class, 'index'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);



Route::get('/dashboard/posts/checkSlug', [DashboardPostController::class, 'checkSlug'])->middleware('auth');
Route::get('/dashboard/pengumuman/checkSlug', [DashboardPengumumanController::class, 'checkSlug'])->middleware('auth');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

Route::get('/dashboard/setting', function () {
    return view('dashboard.setting');
})->middleware('auth');

Route::resource('/dashboard/posts', DashboardPostController::class)->middleware('auth');
Route::resource('/dashboard/pengumuman', DashboardPengumumanController::class)->middleware('auth');
Route::resource('/dashboard/struktur-organisasi', DashboardStrukturController::class)->parameters([
    'struktur-organisasi' => 'struktur' // Memaksa parameter menjadi {struktur}
])->middleware('auth');

Route::get('/dashboard/home', [HomeContentController::class, 'index'])->middleware('auth');
Route::get('/dashboard/home/edit', [HomeContentController::class, 'edit'])->middleware('auth');
Route::put('/dashboard/home', [HomeContentController::class, 'update'])->middleware('auth');


Route::get('/dashboard/visimisi', [VisiMisiController::class, 'index'])->middleware('auth');
Route::get('/dashboard/visimisi/edit', [VisiMisiController::class, 'edit'])->middleware('auth');
Route::put('/dashboard/visimisi', [VisiMisiController::class, 'update'])->middleware('auth');



Route::middleware(['auth'])->group(function () {
    // URL ini harus sesuai dengan yang diketik di browser atau href
    Route::get('/dashboard/population', [PopulationController::class, 'index'])->name('population.index');
    Route::post('/dashboard/population/import', [PopulationController::class, 'import'])->name('population.import');
});

Route::resource('/dashboard/galery', GaleryController::class)->middleware('auth');





Route::get('/home', function () {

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

    return view('home', [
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
})->name('home');


Route::get('/opsi3', function () {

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

    return view('opsi3', [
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
})->name('opsi3');


Route::get('/layanan/pantau', [PengajuanSuratController::class, 'pantau'])->name('layanan.pantau')->middleware('auth');