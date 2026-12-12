<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin ThriftVibe',
            'email'    => 'admin@thriftvibe.com',
            'password' => 'password',
            'role'     => 'admin',
            'whatsapp' => '081234567890',
            'alamat'   => 'Studio Kurasi ThriftVibe, Purwakarta, Jawa Barat',
        ]);

        User::create([
            'name'     => 'Pembeli ThriftVibe',
            'email'    => 'buyer@thriftvibe.com',
            'password' => 'password',
            'role'     => 'buyer',
            'whatsapp' => '085798765432',
            'alamat'   => 'Jl. Veteran No. 8, Nagri Kaler, Purwakarta',
        ]);
    }
}
