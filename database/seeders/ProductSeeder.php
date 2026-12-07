<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'HOLLOW Botanical Tee',
                'deskripsi' => 'Kaos putih dengan desain grafis botanical yang memadukan tipografi HOLLOW dan ilustrasi tanaman bergaya klasik. Menghadirkan karakter artistik dengan sentuhan streetwear minimalis.',
                'gambar' => 'images/project1.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Y2K Chrome Tee',
                'deskripsi' => 'Kaos putih dengan grafis HOLLOW bernuansa chrome biru dan sentuhan estetika Y2K. Desain ini menghadirkan perpaduan visual futuristik dan karakter streetwear modern.',
                'gambar' => 'images/project2.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Distressed Tee',
                'deskripsi' => 'Kaos hitam dengan desain tulisan HOLLOW berwarna putih dan efek distressed. Tampilan grafis yang tegas memberikan kesan bold, klasik, dan autentik.',
                'gambar' => 'images/project3.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Galaxy Tee',
                'deskripsi' => 'Kaos hitam dengan komposisi grafis HOLLOW yang dipenuhi elemen bintang, simbol, dan tipografi futuristik. Terinspirasi dari visual galaksi dengan nuansa monokrom.',
                'gambar' => 'images/project4.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Tribal Chrome Tee',
                'deskripsi' => 'Kaos hitam dengan desain tipografi HOLLOW bergaya tribal chrome bernuansa biru metalik. Memiliki detail grafis kompleks yang memberikan identitas visual kuat.',
                'gambar' => 'images/project5.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Pink Graffiti Tee',
                'deskripsi' => 'Kaos putih dengan grafis tulisan bergaya graffiti berwarna hitam dan pink. Perpaduan efek halftone dan bentuk tipografi ekspresif menghadirkan karakter streetwear yang playful.',
                'gambar' => 'images/project6.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Cloud Tee',
                'deskripsi' => 'Kaos hitam dengan desain tipografi HOLLOW yang dipadukan ilustrasi awan dan elemen bintang monokrom. Menghadirkan kesan dreamy dengan sentuhan visual klasik.',
                'gambar' => 'images/project7.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Pink Signature Tee',
                'deskripsi' => 'Kaos putih dengan desain signature HOLLOW berwarna pink dan hitam pada bagian bawah depan. Mengusung konsep minimalis dengan grafis yang menjadi pusat perhatian.',
                'gambar' => 'images/project8.jpg',
                'kategori' => 'T-Shirt',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Tribal Denim Jacket',
                'deskripsi' => 'Jaket hitam dengan grafis tribal HOLLOW bernuansa biru metalik pada bagian belakang. Detail ilustrasi dan tipografi memberikan tampilan streetwear yang kuat dan eksklusif.',
                'gambar' => 'images/project9.jpg',
                'kategori' => 'Jacket',
                'status' => 'Aktif',
            ],
            [
                'nama_produk' => 'HOLLOW Chrome Denim Jacket',
                'deskripsi' => 'Jaket hitam dengan komposisi tipografi HOLLOW bergaya chrome dan efek metalik biru pada bagian belakang. Desainnya memadukan estetika futuristik dan karakter streetwear.',
                'gambar' => 'images/project10.jpg',
                'kategori' => 'Jacket',
                'status' => 'Aktif',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['nama_produk' => $product['nama_produk']],
                $product
            );
        }
    }
}
