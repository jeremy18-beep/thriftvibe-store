<?php

namespace Database\Seeders;

use App\Models\Etalase;
use Illuminate\Database\Seeder;

class EtalaseSeeder extends Seeder
{
    public function run(): void
    {
        $etalases = [
            [
                'nama_etalase' => 'Jaket & Hoodie',
                'keterangan'   => 'Outerwear workwear, varsity klasik, dan hoodie heavyweight kurasi pilihan.',
            ],
            [
                'nama_etalase' => 'Kaos Vintage',
                'keterangan'   => 'Koleksi kaos band era 90-an dan streetwear graphic tee dengan karakter wash autentik.',
            ],
            [
                'nama_etalase' => 'Celana & Denim',
                'keterangan'   => 'Denim straight leg, celana cargo vintage, dan corduroy bernuansa retro.',
            ],
            [
                'nama_etalase' => 'Sepatu & Aksesoris',
                'keterangan'   => 'Sneakers second original dan topi kasual branded siap pakai.',
            ],
        ];

        foreach ($etalases as $etalase) {
            Etalase::create($etalase);
        }
    }
}
