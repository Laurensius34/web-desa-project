<?php
namespace Database\Seeders;

use App\Models\HomeContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeContentSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        HomeContent::firstOrCreate(
            ['email' => 'info@gedungpusatkota.com'],
            [
                'hero_title'    => 'Selamat Datang di Website Kami',
                'hero_subtitle' => 'Website resmi untuk informasi, pengumuman, dan artikel terbaru.',
                'about_text'    => 'Kami berkomitmen menyajikan informasi yang akurat, cepat, dan mudah diakses oleh semua pengguna.',
                'contact'       => '+62 821 1234 5678',
                'address'       => 'Jl. Seroja, Gang Jeruk, Kelurahan Tonja Denpasar Utara, Bali 80239',
                'instagram_link' => 'https://instagram.com/gedungpusatkota',
                'facebook_link' => 'https://facebook.com/gedungpusatkota',
                'twitter_link' => 'https://twitter.com/gedungpusatkota',
                'google_maps_iframe' => ' <iframe src = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29913.430278595828!2d119.50668499999999!3d-9.61067905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2c4b1f33944843cf%3A0x6f071c62cccafbb8!2sUmbu%20Riri%2C%20Kec.%20Katikutana%2C%20Kabupaten%20Sumba%20Tengah%2C%20Nusa%20Tenggara%20Tim.!5e1!3m2!1sid!2sid!4v1771117241390!5m2!1sid!2sid"width = "600"height = "450"style = "border:0;"allowfullscreen = ""loading = "lazy"referrerpolicy = "no-referrer-when-downgrade"></iframe>',
                'luas_wilayah' => '1240.50',
            ]
        );
    }
}