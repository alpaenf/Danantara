<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'Danantara Indonesia Luncurkan Platform Transparansi Investasi',
                'slug' => 'peluncuran-platform-transparansi',
                'excerpt' => 'Platform digital baru untuk meningkatkan transparansi dan akuntabilitas investasi nasional resmi diluncurkan',
                'content' => '<p>Danantara Indonesia resmi meluncurkan platform transparansi investasi nasional yang memungkinkan publik mengakses informasi lengkap tentang proyek-proyek investasi strategis di seluruh Indonesia.</p>',
                'category' => 'announcement',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Proyek Jalan Tol Trans Sumatera Capai Progress 65%',
                'slug' => 'progress-jalan-tol-trans-sumatera',
                'excerpt' => 'Pembangunan jalan tol Trans Sumatera menunjukkan kemajuan signifikan dengan pencapaian 65% dari total target',
                'content' => '<p>Proyek strategis nasional jalan tol Trans Sumatera telah mencapai progress 65%, menandai pencapaian penting dalam upaya meningkatkan konektivitas pulau Sumatera.</p>',
                'category' => 'progress',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Groundbreaking Pembangunan Ibu Kota Nusantara Dilaksanakan',
                'slug' => 'groundbreaking-ikn',
                'excerpt' => 'Presiden memimpin upacara groundbreaking pembangunan Ibu Kota Nusantara di Kalimantan Timur',
                'content' => '<p>Upacara groundbreaking pembangunan Ibu Kota Nusantara (IKN) resmi dilaksanakan, menandai dimulainya proyek ambisius relokasi ibu kota negara.</p>',
                'category' => 'announcement',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Pelabuhan Patimban Mulai Beroperasi Penuh',
                'slug' => 'operasional-pelabuhan-patimban',
                'excerpt' => 'Pelabuhan internasional Patimban resmi beroperasi penuh untuk mendukung ekspor-impor nasional',
                'content' => '<p>Pelabuhan Patimban di Subang, Jawa Barat, kini telah beroperasi penuh dengan fasilitas world-class untuk meningkatkan kapasitas logistik nasional.</p>',
                'category' => 'achievement',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'MRT Jakarta Fase 2 Capai Progress 42%',
                'slug' => 'mrt-jakarta-fase-2-progress',
                'excerpt' => 'Proyek perluasan MRT Jakarta dari Bundaran HI ke Kota telah mencapai 42% dengan target selesai 2026',
                'content' => '<p>Pembangunan MRT Jakarta Fase 2 terus berjalan sesuai jadwal dengan pencapaian progress 42%. Proyek ini diharapkan selesai pada tahun 2026.</p>',
                'category' => 'progress',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Investasi Smelter Nikel Morowali Capai Rp 95 Triliun',
                'slug' => 'investasi-smelter-nikel-morowali',
                'excerpt' => 'Proyek hilirisasi nikel di Morowali menarik investasi besar untuk mendukung industri baterai kendaraan listrik',
                'content' => '<p>Proyek smelter nikel di Morowali, Sulawesi Tengah, telah menarik investasi senilai Rp 95 triliun untuk mendukung industri baterai kendaraan listrik global.</p>',
                'category' => 'investment',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'PLTS Cirata Terapung Terbesar di Asia Tenggara',
                'slug' => 'plts-cirata-terbesar-asean',
                'excerpt' => 'Pembangkit Listrik Tenaga Surya terapung di Waduk Cirata menjadi yang terbesar di kawasan Asia Tenggara',
                'content' => '<p>PLTS Cirata di Purwakarta merupakan pembangkit listrik tenaga surya terapung terbesar di Asia Tenggara, mendukung transisi energi terbarukan Indonesia.</p>',
                'category' => 'achievement',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Studi Kelayakan Jembatan Selat Sunda Dimulai',
                'slug' => 'studi-kelayakan-jembatan-selat-sunda',
                'excerpt' => 'Pemerintah mulai studi kelayakan mega proyek jembatan penghubung Pulau Jawa dan Sumatera',
                'content' => '<p>Studi kelayakan untuk pembangunan Jembatan Selat Sunda yang akan menghubungkan Pulau Jawa dan Sumatera telah dimulai dengan melibatkan konsultan internasional.</p>',
                'category' => 'announcement',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(18),
            ],
            [
                'title' => 'LRT Jabodebek Resmi Beroperasi Komersial',
                'slug' => 'lrt-jabodebek-operasional',
                'excerpt' => 'Light Rail Transit Jabodebek mulai beroperasi komersial melayani rute Jakarta-Bekasi',
                'content' => '<p>LRT Jabodebek resmi beroperasi komersial, menandai era baru transportasi massal modern di wilayah Jabodetabek untuk mengurangi kemacetan.</p>',
                'category' => 'achievement',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Kilang Minyak Tuban Targetkan Selesai 2026',
                'slug' => 'kilang-minyak-tuban-target-2026',
                'excerpt' => 'Pembangunan kilang minyak modern di Tuban ditargetkan selesai 2026 untuk meningkatkan ketahanan energi',
                'content' => '<p>Proyek Refinery Development di Tuban, Jawa Timur, ditargetkan selesai pada tahun 2026 dengan kapasitas produksi yang akan meningkatkan ketahanan energi nasional.</p>',
                'category' => 'progress',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(22),
            ],
            [
                'title' => 'Kawasan Industri Batang Tarik Investor Global',
                'slug' => 'kawasan-industri-batang-investor',
                'excerpt' => 'Zona ekonomi khusus Batang berhasil menarik minat investor global untuk manufaktur dan ekspor',
                'content' => '<p>Kawasan Industri Batang sebagai zona ekonomi khusus telah menarik minat sejumlah investor global untuk membangun fasilitas manufaktur berorientasi ekspor.</p>',
                'category' => 'investment',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(25),
            ],
            [
                'title' => 'Kereta Cepat Jakarta-Bandung Raih Penghargaan Internasional',
                'slug' => 'kereta-cepat-penghargaan',
                'excerpt' => 'Proyek Whoosh mendapat penghargaan sebagai proyek infrastruktur terbaik di kawasan Asia Pasifik',
                'content' => '<p>Kereta Cepat Jakarta-Bandung (Whoosh) meraih penghargaan internasional sebagai proyek infrastruktur terbaik di kawasan Asia Pasifik tahun 2023.</p>',
                'category' => 'achievement',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(28),
            ],
        ];

        foreach ($news as $item) {
            News::create($item);
        }
    }
}
