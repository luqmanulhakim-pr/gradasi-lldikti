<?php

namespace Database\Seeders;

use App\Models\KontenLanding;
use Illuminate\Database\Seeder;

class KontenLandingSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Statistik
            [
                'kunci' => 'stat_jumlah_pt',
                'label' => 'Jumlah Perguruan Tinggi',
                'nilai' => '420',
                'tipe'  => 'teks',
                'grup'  => 'Statistik',
            ],
            [
                'kunci' => 'stat_jumlah_dosen',
                'label' => 'Jumlah Dosen Aktif',
                'nilai' => '31.169',
                'tipe'  => 'teks',
                'grup'  => 'Statistik',
            ],
            [
                'kunci' => 'stat_jumlah_mahasiswa',
                'label' => 'Jumlah Mahasiswa',
                'nilai' => '756K+',
                'tipe'  => 'teks',
                'grup'  => 'Statistik',
            ],
            [
                'kunci' => 'stat_jumlah_prodi',
                'label' => 'Jumlah Program Studi',
                'nilai' => '1.713',
                'tipe'  => 'teks',
                'grup'  => 'Statistik',
            ],
            
            // Tentang
            [
                'kunci' => 'tentang_judul',
                'label' => 'Judul Tentang GRADASI',
                'nilai' => 'Membangun Ekosistem Inovasi Perguruan Tinggi',
                'tipe'  => 'teks',
                'grup'  => 'Tentang',
            ],
            [
                'kunci' => 'tentang_paragraf_1',
                'label' => 'Paragraf 1 (Tentang)',
                'nilai' => 'GRADASI melibatkan kolaborasi erat Pentahelix antara Perguruan Tinggi, LLDIKTI, Pemerintah Daerah, DUDI (Dunia Usaha Dunia Industri), dan Masyarakat.',
                'tipe'  => 'teks',
                'grup'  => 'Tentang',
            ],
            [
                'kunci' => 'tentang_paragraf_2',
                'label' => 'Paragraf 2 (Tentang)',
                'nilai' => 'Sebagai daya pendorong program ini, ekosistem LLDIKTI Wilayah IV (Jawa Barat & Banten) bergerak bersama untuk mewujudkan inovasi nyata yang dirasakan masyarakat.',
                'tipe'  => 'teks',
                'grup'  => 'Tentang',
            ],
            [
                'kunci' => 'tentang_gambar',
                'label' => 'Gambar Pentahelix (Tentang)',
                'nilai' => 'build/assets/elemen-gradasi.png',
                'tipe'  => 'gambar',
                'grup'  => 'Tentang',
            ],
            
            // Hero
            [
                'kunci' => 'hero_background',
                'label' => 'Background Hero',
                'nilai' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop', // placeholder foto bagus tim kolaborasi
                'tipe'  => 'gambar',
                'grup'  => 'Hero',
            ],
            [
                'kunci' => 'hero_subtitle',
                'label' => 'Subtitle Hero (Gotong Royong...)',
                'nilai' => 'Gotong Royong Akademisi Bersinergi dan Berinovasi',
                'tipe'  => 'teks',
                'grup'  => 'Hero',
            ],
            [
                'kunci' => 'hero_deskripsi',
                'label' => 'Deskripsi Hero',
                'nilai' => 'GRADASI merupakan model fasilitasi kolaborasi yang dikembangkan LLDIKTI Wilayah IV untuk mengorkestrasi sinergi perguruan tinggi, pemerintah daerah, dunia usaha, dan pemangku kepentingan lainnya dalam menyelesaikan berbagai isu strategis melalui pendekatan pentahelix.',
                'tipe'  => 'teks',
                'grup'  => 'Hero',
            ],
        ];

        foreach ($data as $item) {
            KontenLanding::firstOrCreate(['kunci' => $item['kunci']], $item);
        }
        
        $this->command->info('Data Konten Landing berhasil disisipkan.');
    }
}
