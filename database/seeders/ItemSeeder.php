<?php

namespace Database\Seeders;

use App\Models\Etalase;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $jaket   = Etalase::where('nama_etalase', 'Jaket & Hoodie')->firstOrFail();
        $kaos    = Etalase::where('nama_etalase', 'Kaos Vintage')->firstOrFail();
        $celana  = Etalase::where('nama_etalase', 'Celana & Denim')->firstOrFail();
        $sepatu  = Etalase::where('nama_etalase', 'Sepatu & Aksesoris')->firstOrFail();

        $items = [
            // 1. Jaket & Hoodie
            [
                'etalase_id'  => $jaket->id,
                'nama_barang' => 'Carhartt Active Hoodie',
                'merek'       => 'Carhartt',
                'ukuran'      => 'L (Boxy Fit)',
                'kondisi'     => '9/10 Like New',
                'harga'       => 485000,
                'stok'        => 2,
                'deskripsi'   => 'Hoodie heavyweight katun fleece tebal warna arang dengan saku kanguru dan patch logo Carhartt original. Sudah laundry bersih & wangi.',
                'gambar'      => 'thrift/hoodie-carhartt.jpg',
            ],
            [
                'etalase_id'  => $jaket->id,
                'nama_barang' => 'Dickies Work Jacket',
                'merek'       => 'Dickies',
                'ukuran'      => 'XL',
                'kondisi'     => '8.5/10 Good',
                'harga'       => 420000,
                'stok'        => 3,
                'deskripsi'   => 'Jaket Eisenhower workwear berbahan twill kokoh dengan resleting kuningan lancar dan lapisan quilted tipis yang nyaman dipakai harian.',
                'gambar'      => 'thrift/jaket-dickies.jpg',
            ],
            [
                'etalase_id'  => $jaket->id,
                'nama_barang' => 'Vintage Varsity Jacket',
                'merek'       => 'DeLONG Vintage',
                'ukuran'      => 'L',
                'kondisi'     => '8.5/10 Good',
                'harga'       => 530000,
                'stok'        => 1,
                'deskripsi'   => 'Jaket varsity wool dengan bordir chenille klasik, rib kerah dan lengan masih kencang, tanpa sobek atau noda permanen.',
                'gambar'      => 'thrift/varsity-vintage.jpg',
            ],

            // 2. Kaos Vintage
            [
                'etalase_id'  => $kaos->id,
                'nama_barang' => 'Kaos Band 90s Wash',
                'merek'       => 'Giant Tag 90s',
                'ukuran'      => 'L',
                'kondisi'     => '8.5/10 Vintage Fade',
                'harga'       => 245000,
                'stok'        => 2,
                'deskripsi'   => 'Kaos band era 90-an dengan efek faded charcoal alami, sablon plastisol cracking halus khas vintage, jahitan rapi.',
                'gambar'      => 'thrift/kaos-band-90s.jpg',
            ],
            [
                'etalase_id'  => $kaos->id,
                'nama_barang' => 'Stussy Graphic Tee',
                'merek'       => 'Stussy',
                'ukuran'      => 'M',
                'kondisi'     => '9/10 Like New',
                'harga'       => 275000,
                'stok'        => 3,
                'deskripsi'   => 'Kaos streetwear Stussy dengan sablon grafis punggung tajam, bahan katun combed tebal tidak menerawang, kerah masih rapat.',
                'gambar'      => 'thrift/kaos-stussy.jpg',
            ],

            // 3. Celana & Denim
            [
                'etalase_id'  => $celana->id,
                'nama_barang' => 'Celana Cargo Vintage',
                'merek'       => 'Rothco Surplus',
                'ukuran'      => '32 (M-L)',
                'kondisi'     => '9/10 Like New',
                'harga'       => 260000,
                'stok'        => 4,
                'deskripsi'   => 'Celana cargo 6 saku berbahan ripstop katun awet dengan tali serut di bagian bawah kaki, potongan relaxed fit.',
                'gambar'      => 'thrift/celana-cargo.jpg',
            ],
            [
                'etalase_id'  => $celana->id,
                'nama_barang' => "Levi's 501 Straight Denim",
                'merek'       => "Levi's",
                'ukuran'      => '31',
                'kondisi'     => '9/10 Good Fade',
                'harga'       => 365000,
                'stok'        => 2,
                'deskripsi'   => "Denim klasik Levi's 501 button-fly potongan straight leg dengan karakter fading biru medium autentik dan red tab utuh.",
                'gambar'      => 'thrift/levis-501.jpg',
            ],
            [
                'etalase_id'  => $celana->id,
                'nama_barang' => 'Celana Corduroy Brown',
                'merek'       => 'Uniqlo U Vintage',
                'ukuran'      => '32',
                'kondisi'     => '9.5/10 Mint',
                'harga'       => 230000,
                'stok'        => 3,
                'deskripsi'   => 'Celana corduroy cokelat tanah dengan tekstur garis lembut, potongan straight sedikit longgar, sangat cocok untuk gaya monokrom & earth tone.',
                'gambar'      => 'thrift/celana-corduroy.jpg',
            ],

            // 4. Sepatu & Aksesoris
            [
                'etalase_id'  => $sepatu->id,
                'nama_barang' => 'New Balance 550 Second',
                'merek'       => 'New Balance',
                'ukuran'      => '42 (26.5 cm)',
                'kondisi'     => '9/10 Clean',
                'harga'       => 780000,
                'stok'        => 1,
                'deskripsi'   => 'Sneakers retro basket New Balance 550 colorway monokrom putih-abu. Upper kulit mulus, outsole tebal, sudah deep clean.',
                'gambar'      => 'thrift/sepatu-nb550.jpg',
            ],
            [
                'etalase_id'  => $sepatu->id,
                'nama_barang' => 'Polo Ralph Lauren Cap',
                'merek'       => 'Polo Ralph Lauren',
                'ukuran'      => 'All Size (Adjustable)',
                'kondisi'     => '9/10 Like New',
                'harga'       => 195000,
                'stok'        => 3,
                'deskripsi'   => 'Topi chino klasik dengan bordir pony khas Polo Ralph Lauren, strap gesper kulit belakang mulus, warna masih pekat.',
                'gambar'      => 'thrift/topi-polo.jpg',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
