<?php

namespace Database\Seeders;

use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $reports = [
            // Laporan Tahunan
            [
                'title' => 'Laporan Tahunan 2024',
                'slug' => 'laporan-tahunan-2024',
                'description' => 'Laporan kinerja dan pencapaian investasi nasional tahun 2024 yang mencakup seluruh proyek strategis di Indonesia',
                'type' => 'annual',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-12-31',
            ],
            [
                'title' => 'Laporan Tahunan 2023',
                'slug' => 'laporan-tahunan-2023',
                'description' => 'Ringkasan lengkap kinerja investasi dan proyek infrastruktur sepanjang tahun 2023',
                'type' => 'annual',
                'year' => 2023,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2023-12-31',
            ],
            
            // Laporan Kuartalan 2024
            [
                'title' => 'Laporan Kuartal 4 Tahun 2024',
                'slug' => 'laporan-kuartal-4-2024',
                'description' => 'Evaluasi kinerja kuartal keempat 2024 dengan fokus pada penyelesaian proyek strategis',
                'type' => 'quarterly',
                'year' => 2024,
                'quarter' => 4,
                'is_published' => true,
                'report_date' => '2024-12-31',
            ],
            [
                'title' => 'Laporan Kuartal 3 Tahun 2024',
                'slug' => 'laporan-kuartal-3-2024',
                'description' => 'Pencapaian dan progress proyek pada kuartal ketiga 2024',
                'type' => 'quarterly',
                'year' => 2024,
                'quarter' => 3,
                'is_published' => true,
                'report_date' => '2024-09-30',
            ],
            [
                'title' => 'Laporan Kuartal 2 Tahun 2024',
                'slug' => 'laporan-kuartal-2-2024',
                'description' => 'Analisis kinerja semester pertama dan proyeksi semester kedua 2024',
                'type' => 'quarterly',
                'year' => 2024,
                'quarter' => 2,
                'is_published' => true,
                'report_date' => '2024-06-30',
            ],
            [
                'title' => 'Laporan Kuartal 1 Tahun 2024',
                'slug' => 'laporan-kuartal-1-2024',
                'description' => 'Laporan pembukaan tahun 2024 dengan target dan strategi investasi',
                'type' => 'quarterly',
                'year' => 2024,
                'quarter' => 1,
                'is_published' => true,
                'report_date' => '2024-03-31',
            ],
            
            // Laporan Keuangan
            [
                'title' => 'Laporan Keuangan Audit 2024',
                'slug' => 'laporan-keuangan-audit-2024',
                'description' => 'Laporan hasil audit keuangan independen terhadap seluruh portofolio investasi 2024',
                'type' => 'financial',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-12-31',
            ],
            [
                'title' => 'Laporan Keuangan Semester 2 Tahun 2024',
                'slug' => 'laporan-keuangan-semester-2-2024',
                'description' => 'Analisis mendalam arus kas dan realisasi anggaran semester kedua 2024',
                'type' => 'financial',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-06-30',
            ],
            [
                'title' => 'Laporan Keuangan Audit 2023',
                'slug' => 'laporan-keuangan-audit-2023',
                'description' => 'Laporan audit keuangan tahun 2023 yang telah diverifikasi oleh auditor eksternal',
                'type' => 'financial',
                'year' => 2023,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2023-12-31',
            ],
            
            // Laporan Keberlanjutan
            [
                'title' => 'Laporan Keberlanjutan 2024',
                'slug' => 'laporan-keberlanjutan-2024',
                'description' => 'Evaluasi dampak lingkungan, sosial, dan tata kelola (ESG) dari seluruh proyek investasi 2024',
                'type' => 'sustainability',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-12-31',
            ],
            [
                'title' => 'Laporan Dampak Sosial Ekonomi 2024',
                'slug' => 'laporan-dampak-sosial-ekonomi-2024',
                'description' => 'Analisis kontribusi proyek terhadap penyerapan tenaga kerja dan pertumbuhan ekonomi daerah',
                'type' => 'sustainability',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-11-30',
            ],
            [
                'title' => 'Laporan Keberlanjutan 2023',
                'slug' => 'laporan-keberlanjutan-2023',
                'description' => 'Dokumentasi pencapaian target SDGs dan komitmen keberlanjutan tahun 2023',
                'type' => 'sustainability',
                'year' => 2023,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2023-12-31',
            ],
            
            // Laporan Kuartalan 2023
            [
                'title' => 'Laporan Kuartal 4 Tahun 2023',
                'slug' => 'laporan-kuartal-4-2023',
                'description' => 'Penutupan tahun 2023 dengan rekapitulasi pencapaian seluruh target investasi',
                'type' => 'quarterly',
                'year' => 2023,
                'quarter' => 4,
                'is_published' => true,
                'report_date' => '2023-12-31',
            ],
            [
                'title' => 'Laporan Kuartal 3 Tahun 2023',
                'slug' => 'laporan-kuartal-3-2023',
                'description' => 'Momentum pertumbuhan investasi pada kuartal ketiga 2023',
                'type' => 'quarterly',
                'year' => 2023,
                'quarter' => 3,
                'is_published' => true,
                'report_date' => '2023-09-30',
            ],
            
            // Laporan Tambahan
            [
                'title' => 'Laporan Transparansi & Tata Kelola 2024',
                'slug' => 'laporan-transparansi-tata-kelola-2024',
                'description' => 'Dokumentasi implementasi prinsip good governance dan transparansi dalam pengelolaan investasi',
                'type' => 'annual',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-12-15',
            ],
            [
                'title' => 'Laporan Keuangan Semester 1 Tahun 2024',
                'slug' => 'laporan-keuangan-semester-1-2024',
                'description' => 'Realisasi anggaran dan proyeksi keuangan paruh pertama tahun 2024',
                'type' => 'financial',
                'year' => 2024,
                'quarter' => null,
                'is_published' => true,
                'report_date' => '2024-06-30',
            ],
        ];

        foreach ($reports as $report) {
            Report::updateOrCreate(
                ['slug' => $report['slug']],
                $report
            );
        }
    }
}
