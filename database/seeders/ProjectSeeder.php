<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'HOLLOW Botanical Tee',
                'description' => 'Kaos putih dengan desain grafis botanical yang memadukan tipografi HOLLOW dan ilustrasi tanaman bergaya klasik. Menghadirkan karakter artistik dengan sentuhan streetwear minimalis.',
                'image' => 'product1.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Y2K Chrome Tee',
                'description' => 'Kaos putih dengan grafis HOLLOW bernuansa chrome biru dan sentuhan estetika Y2K. Desain ini menghadirkan perpaduan visual futuristik dan karakter streetwear modern.',
                'image' => 'product2.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Distressed Tee',
                'description' => 'Kaos hitam dengan desain tulisan HOLLOW berwarna putih dan efek distressed. Tampilan grafis yang tegas memberikan kesan bold, klasik, dan autentik.',
                'image' => 'product3.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Galaxy Tee',
                'description' => 'Kaos hitam dengan komposisi grafis HOLLOW yang dipenuhi elemen bintang, simbol, dan tipografi futuristik. Terinspirasi dari visual galaksi dengan nuansa monokrom.',
                'image' => 'product4.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Tribal Chrome Tee',
                'description' => 'Kaos hitam dengan desain tipografi HOLLOW bergaya tribal chrome bernuansa biru metalik. Memiliki detail grafis kompleks yang memberikan identitas visual kuat.',
                'image' => 'product5.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Pink Graffiti Tee',
                'description' => 'Kaos putih dengan grafis tulisan bergaya graffiti berwarna hitam dan pink. Perpaduan efek halftone dan bentuk tipografi ekspresif menghadirkan karakter streetwear yang playful.',
                'image' => 'product6.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Cloud Tee',
                'description' => 'Kaos hitam dengan desain tipografi HOLLOW yang dipadukan ilustrasi awan dan elemen bintang monokrom. Menghadirkan kesan dreamy dengan sentuhan visual klasik.',
                'image' => 'product7.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Pink Signature Tee',
                'description' => 'Kaos putih dengan desain signature HOLLOW berwarna pink dan hitam pada bagian bawah depan. Mengusung konsep minimalis dengan grafis yang menjadi pusat perhatian.',
                'image' => 'product8.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Tribal Denim Jacket',
                'description' => 'Jaket hitam dengan grafis tribal HOLLOW bernuansa biru metalik pada bagian belakang. Detail ilustrasi dan tipografi memberikan tampilan streetwear yang kuat dan eksklusif.',
                'image' => 'product9.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'HOLLOW Chrome Denim Jacket',
                'description' => 'Jaket hitam dengan komposisi tipografi HOLLOW bergaya chrome dan efek metalik biru pada bagian belakang. Desainnya memadukan estetika futuristik dan karakter streetwear.',
                'image' => 'product10.jpg',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
