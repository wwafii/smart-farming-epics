<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tutorial;
use App\Models\Guide;
use App\Models\PlantStatus;
use App\Models\SensorData;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Developer',
            'email' => 'dev@hydroassist.com',
            'password' => Hash::make('password'),
            'role' => 'developer',
        ]);

        User::create([
            'name' => 'Guru Pengelola',
            'email' => 'admin@hydroassist.com',
            'password' => Hash::make('password'),
            'role' => 'pengelola',
        ]);

        User::factory(3)->create(['role' => 'pengelola']);

        // Gardening Titles with GUARANTEED Working Dummy Videos
        $tutorials = [
            [
                'title' => 'Cara Menanam Selada Hidroponik', 
                'video_url' => 'https://www.youtube.com/embed/aqz-KE-bpKQ', // Big Buck Bunny (Common Testing Video)
                'description' => 'Panduan lengkap langkah demi langkah menanam selada menggunakan sistem hidroponik NFT.'
            ],
            [
                'title' => 'Pemeliharaan Nutrisi AB Mix', 
                'video_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4', // Nature Video
                'description' => 'Cara mencampur nutrisi A dan B agar tanaman tumbuh subur dan sehat.'
            ],
            [
                'title' => 'Pembersihan Sistem Pipa NFT', 
                'video_url' => 'https://www.youtube.com/embed/Bey4XXJAqS8', // Lo-fi music (Very stable embed)
                'description' => 'Menjaga kebersihan pipa sangat penting untuk mencegah jamur dan bakteri pada akar.'
            ],
            [
                'title' => 'Mengatasi Hama pada Sayuran', 
                'video_url' => 'https://www.youtube.com/embed/aqz-KE-bpKQ', 
                'description' => 'Tips mendeteksi dan mengusir hama ulat atau kutu daun secara alami.'
            ],
            [
                'title' => 'Panen dan Penanganan Sayur Segar', 
                'video_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4', 
                'description' => 'Cara memanen sayuran agar tidak layu dan tetap segar sampai ke tangan pembeli.'
            ],
        ];

        foreach ($tutorials as $t) Tutorial::create($t);

        // Guides
        $guides = [
            ['title' => 'Mengenal Hidroponik', 'content' => "Hidroponik adalah metode budidaya tanaman dengan menggunakan air yang diperkaya nutrisi sebagai media tumbuh utama.\n\nKeunggulannya:\n1. Tidak membutuhkan tanah\n2. Hemat penggunaan air\n3. Pertumbuhan tanaman lebih cepat\n4. Bebas dari gulma dan hama tanah."],
            ['title' => 'Persiapan Nutrisi AB Mix', 'content' => "Nutrisi AB Mix adalah makanan utama tanaman hidroponik.\n\nLangkah pencampuran:\n1. Siapkan 1 liter air bersih.\n2. Masukkan 5ml Nutrisi A, aduk rata.\n3. Masukkan 5ml Nutrisi B, aduk kembali.\n4. Pastikan nilai PPM sesuai dengan jenis tanaman (Selada: 600-900 PPM)."],
            ['title' => 'Cara Menyemai di Rockwool', 'content' => "1. Potong rockwool menjadi kotak ukuran 2.5cm.\n2. Basahi rockwool dengan air bersih.\n3. Buat lubang kecil di tengah.\n4. Masukkan benih (1-2 biji).\n5. Simpan di tempat gelap hingga berkecambah, lalu segera kenalkan ke sinar matahari pagi."],
        ];
        foreach ($guides as $g) Guide::create($g);

        // Plant Status
        $plants = [
            ['plant_name' => 'Selada Keriting', 'status' => 'Sehat', 'description' => 'Warna hijau cerah, akar putih bersih, nutrisi terjaga pada 800 PPM.'],
            ['plant_name' => 'Kangkung Hidroponik', 'status' => 'Perlu Nutrisi', 'description' => 'Daun bagian bawah mulai menguning, perlu penambahan AB Mix segera.'],
            ['plant_name' => 'Bayam Merah', 'status' => 'Sehat', 'description' => 'Pertumbuhan sangat cepat, tinggi mencapai 15cm, siap panen 3 hari lagi.'],
            ['plant_name' => 'Pakcoy', 'status' => 'pH Rendah', 'description' => 'pH air terdeteksi 5.2, segera tambahkan pH Up untuk menormalkan ke 6.0.'],
        ];
        foreach ($plants as $p) PlantStatus::create($p);

        // Sensor Data
        SensorData::factory(100)->create();

        // Products (Vegetables Only)
        $vegetables = [
            'Selada Keriting (1kg)', 'Selada Romaine (500g)', 'Kangkung (1 ikat)', 
            'Bayam Hijau (1 ikat)', 'Bayam Merah (1 ikat)', 'Pakcoy (1kg)', 
            'Sawi Pagoda (500g)', 'Tomat Cherry (250g)'
        ];
        foreach ($vegetables as $name) {
            Product::create([
                'name' => $name,
                'price' => rand(5000, 35000),
                'stock' => rand(10, 50),
                'description' => 'Sayuran segar bebas pestisida hasil panen HydroAssist.'
            ]);
        }

        // Sales
        Sale::factory(50)->create();
    }
}
