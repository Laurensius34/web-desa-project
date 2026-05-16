<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Pengumuman;
use App\Models\VisiMisi;
use App\Models\HomeContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Buat Admin Tunggal 
        $admin = User::firstOrCreate(
            ['email' => 'laurensiusdatukadingi@gmail.com'], // Email login 
            [
                'name' => 'Admin',
                'password' => Hash::make('desatest11'), // Password login 
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Buat Post & Pengumuman (Semua penulisnya otomatis Admin)

        Post::factory(20)->create([
            'author_id' => $admin->id
        ]);

        Pengumuman::factory(20)->create([
            'author_id' => $admin->id
        ]);

        VisiMisi::updateOrCreate(
            ['id' => 1],
            [
                'visi' => 'Menjadi organisasi yang unggul dalam pelayanan dan informasi publik.',
                'misi' => '<ul><li>Menyediakan informasi yang akurat dan terpercaya.</li><li>Meningkatkan efisiensi kerja melalui sistem digital.</li><li>Membangun komunikasi yang baik dengan masyarakat.</li></ul>',
            ]
        );

        // 3. Home Content
        HomeContent::firstOrCreate(
            ['email' => 'info@gedungpusatkota.com'],
            [
                'hero_title' => 'Selamat Datang di Website Kami',
                'hero_subtitle' => 'Website resmi untuk informasi, pengumuman, dan artikel terbaru.',
                'about_text' => 'Kami berkomitmen menyajikan informasi yang akurat, cepat, dan mudah diakses oleh semua pengguna.',
                'contact' => '+62 21 1234 5678',
                'address' => 'Jl. Seroja, Gang Jeruk, Kelurahan Tonja Denpasar Utara, Bali 80239'
            ]
        );
    }
}