<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Buat Admin Tunggal
        $admin = User::firstOrCreate(
            ['email' => 'laurensiusdatukadingi@gmail.com'], // Email login
            [
                'name'              => 'Admin',
                'password'          => Hash::make('desatest11'), // Password login
                'is_admin'          => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
