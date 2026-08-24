<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Daftar ini diambil langsung dari nilai kolom `category` yang sudah
     * ada di tabel `services` (hasil cek database Anda saat ini).
     */
    public function run(): void
    {
        $categories = [
            'Sertifikasi ISO',
            'Sertifikasi Badan Usaha',
            'Pendirian Perusahaan',
            'Izin Usaha',
            'Sertifikat Kompetensi Kerja',
            'Pelatihan',
            'Paket Layanan',
            'Layanan Dokumen',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }
    }
}