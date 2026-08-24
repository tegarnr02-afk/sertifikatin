<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * ServicePriceSeeder
 *
 * Mengisi kolom `prices` (JSON) pada tabel `services` dengan data harga LAMA
 * yang sebelumnya hardcode di halaman-halaman statis resources/views/layanan/**
 * (sertifikatin.com versi lama, sebelum layanan dikelola lewat admin panel).
 *
 * Setiap item harga punya struktur:
 *   ['label' => ..., 'desc' => ..., 'price' => ...]
 *
 * Seeder ini hanya mengisi service yang `prices`-nya masih NULL/kosong,
 * jadi aman dijalankan ulang tanpa menimpa harga yang sudah di-update manual
 * lewat admin panel.
 *
 * Jalankan:
 *   php artisan db:seed --class=ServicePriceSeeder
 */
class ServicePriceSeeder extends Seeder
{
  public function run(): void
  {
    $prices = $this->getOldPrices();

    foreach ($prices as $slug => $items) {
      $service = DB::table('services')->where('slug', $slug)->first();

      if (!$service) {
        $this->command?->warn("Service dengan slug '{$slug}' tidak ditemukan, dilewati.");
        continue;
      }

      // Hanya isi kalau prices masih kosong, supaya tidak menimpa
      // harga yang sudah diubah manual lewat admin panel.
      if (!empty($service->prices)) {
        continue;
      }

      DB::table('services')->where('slug', $slug)->update([
        'prices' => json_encode($items, JSON_UNESCAPED_UNICODE),
        'updated_at' => now(),
      ]);
    }
  }

  /**
   * Data harga lama, diambil dari halaman statis layanan
   * (resources/views/layanan/**) di project sertifikatin.com lama.
   */
  private function getOldPrices(): array
  {
    return [
      'ahli-k3-bnsp' => [
        ['label' => 'Online', 'desc' => null, 'price' => 'Rp 3.500.000'],
        ['label' => 'Offline', 'desc' => null, 'price' => 'Rp 4.000.000'],
      ],
      'ahli-k3-umum' => [
        ['label' => 'Fresh Graduate', 'desc' => 'Lulus maksimal 1 tahun', 'price' => 'Rp 5.000.000'],
        ['label' => 'Non Perusahaan', 'desc' => null, 'price' => 'Rp 6.000.000'],
        ['label' => 'Perusahaan', 'desc' => null, 'price' => 'Rp 7.000.000'],
      ],
      'akuntan-publik' => [
        ['label' => '25 Juta – 5 Miliar', 'desc' => null, 'price' => 'Rp 21.000.000'],
        ['label' => '5 Miliar – 10 Miliar', 'desc' => null, 'price' => 'Rp 26.000.000'],
        ['label' => '10 Miliar – 20 Miliar', 'desc' => null, 'price' => 'Rp 31.000.000'],
        ['label' => '20 Miliar – 30 Miliar', 'desc' => null, 'price' => 'Rp 41.000.000'],
        ['label' => '30 Miliar – 50 Miliar', 'desc' => null, 'price' => 'Rp 61.000.000'],
        ['label' => '50 Miliar – 100 Miliar', 'desc' => null, 'price' => 'Rp 101.000.000'],
      ],
      'auditor-smk3' => [
        ['label' => 'Online', 'desc' => null, 'price' => 'Rp 4.000.000'],
        ['label' => 'Offline', 'desc' => null, 'price' => 'Rp 6.000.000'],
      ],
      'dokumen-csms' => [
        ['label' => 'Pembuatan Dokumen & Pendampingan Sertifikat CSMS', 'desc' => 'Termasuk pendampingan hingga mendapatkan sertifikat CSMS', 'price' => 'Rp 16.000.000'],
        ['label' => 'Biaya Penerbitan Sertifikat CSMS', 'desc' => 'Berdasarkan besaran biaya pihak yang mengeluarkan sertifikat CSMS', 'price' => 'Menyesuaikan'],
      ],
      'dokumen-smap' => [
        ['label' => 'Kecil', 'desc' => null, 'price' => 'Rp 2.500.000'],
        ['label' => 'Menengah', 'desc' => null, 'price' => 'Rp 2.500.000'],
        ['label' => 'Besar', 'desc' => null, 'price' => 'Rp 2.500.000'],
      ],
      'e-simpan' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 100.000'],
      ],
      'iso-14001' => [
        ['label' => 'Akreditasi Internasional IACUS', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 5.000.000'],
        ['label' => 'Akreditasi Inter-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 8.500.000'],
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report*', 'price' => 'Rp 17.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF', 'desc' => null, 'price' => 'Rp 12.000.000'],
        ['label' => 'Akomodasi Audit KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor', 'price' => 'Free Wilayah Jakarta'],
      ],
      'iso-22000' => [
        ['label' => 'Akreditasi Internasional IACUS', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 6.500.000'],
        ['label' => 'Akreditasi Inter-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 24.000.000'],
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report*', 'price' => 'Rp 58.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF', 'desc' => null, 'price' => 'Rp 11.000.000'],
        ['label' => 'Akomodasi Audit KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor', 'price' => 'Free Wilayah Jakarta'],
      ],
      'iso-27001' => [
        ['label' => 'Akreditasi Internasional IACUS', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 4.500.000'],
        ['label' => 'Akreditasi Inter-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 11.000.000'],
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report*', 'price' => 'Rp 25.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF', 'desc' => null, 'price' => 'Rp 13.000.000'],
        ['label' => 'Akomodasi Audit KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor', 'price' => 'Free Wilayah Jakarta'],
      ],
      'iso-37001' => [
        ['label' => 'Akreditasi Internasional IACUS', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 5.500.000'],
        ['label' => 'Akreditasi Inter-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 11.000.000'],
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report*', 'price' => 'Rp 25.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF', 'desc' => null, 'price' => 'Rp 13.000.000'],
        ['label' => 'Akomodasi Audit KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor', 'price' => 'Free Wilayah Jakarta'],
      ],
      'iso-45001' => [
        ['label' => 'Akreditasi Internasional IACUS', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 4.500.000'],
        ['label' => 'Akreditasi Inter-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 9.000.000'],
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report*', 'price' => 'Rp 25.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF', 'desc' => null, 'price' => 'Rp 13.000.000'],
        ['label' => 'Akomodasi Audit KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor', 'price' => 'Free Wilayah Jakarta'],
      ],
      'iso-9001' => [
        ['label' => 'Akreditasi Internasional IACUS', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 4.500.000'],
        ['label' => 'Akreditasi Inter-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 8.500.000'],
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report', 'price' => 'Rp 18.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF', 'desc' => null, 'price' => 'Rp 13.000.000'],
        ['label' => 'Akomodasi Audit KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor', 'price' => 'Free Wilayah Jakarta'],
      ],
      'lkpm' => [
        ['label' => 'Usaha Mikro – Kecil', 'desc' => '1–5 KBLI. Di atas 5 KBLI: +Rp 150.000/KBLI', 'price' => 'Rp 2.500.000'],
        ['label' => 'Usaha Menengah – Besar', 'desc' => '1–5 KBLI. Di atas 5 KBLI: +Rp 250.000/KBLI', 'price' => 'Rp 3.500.000'],
      ],
      'nkv' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 6.000.000'],
      ],
      'p2k3' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 5.000.000'],
      ],
      'paket-iso-akreditasi-internasional' => [
        ['label' => 'Paket Bundling (ISO 9001 + 45001 + 14001)', 'desc' => null, 'price' => 'Rp 23.000.000'],
      ],
      'paket-iso-akreditasi-kan' => [
        ['label' => 'Akreditasi KAN-IAF', 'desc' => 'Sertifikat + Audit Report (belum termasuk dokumen penerapan dan kunjungan audit)', 'price' => 'Rp 60.000.000'],
        ['label' => 'Pembuatan Dokumen Penerapan + Pendampingan Audit', 'desc' => 'Akreditasi KAN-IAF', 'price' => 'Rp 21.000.000'],
        ['label' => 'Akomodasi Audit Akreditasi KAN-IAF', 'desc' => 'Tiket PP & Hotel Auditor (Free akomodasi wilayah Jakarta)', 'price' => 'Menyesuaikan'],
      ],
      'paket-iso-haccp' => [
        ['label' => 'Paket Bundling', 'desc' => null, 'price' => 'Rp 15.000.000'],
      ],
      'paket-iso-non-akreditasi' => [
        ['label' => 'Paket Bundling (ISO 9001 + 45001 + 14001)', 'desc' => null, 'price' => 'Rp 15.000.000'],
      ],
      'paket-smk3-p2k3' => [
        ['label' => '64 Kriteria Awal', 'desc' => 'Belum termasuk akomodasi kunjungan audit', 'price' => 'Rp 23.500.000'],
        ['label' => '122 Kriteria Transisi', 'desc' => 'Belum termasuk akomodasi kunjungan audit', 'price' => 'Rp 26.000.000'],
        ['label' => '166 Kriteria Lanjutan', 'desc' => 'Belum termasuk akomodasi kunjungan audit', 'price' => 'Rp 28.500.000'],
      ],
      'pelatihan-k3' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 4.000.000'],
      ],
      'pendirian-cv' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 4.500.000'],
      ],
      'pendirian-koperasi' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 7.500.000'],
      ],
      'pendirian-perkumpulan' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 7.500.000'],
      ],
      'pendirian-pt' => [
        ['label' => 'Kecil', 'desc' => '(Modal dasar s/d 5 Miliar)', 'price' => 'Rp 5.500.000'],
        ['label' => 'Menengah', 'desc' => '(Modal dasar 5–10 Miliar)', 'price' => 'Rp 7.500.000'],
        ['label' => 'Besar', 'desc' => '(Modal dasar > 10 Miliar)', 'price' => 'Rp 8.500.000'],
        ['label' => 'PMA', 'desc' => '(Modal dasar > 10 Miliar)', 'price' => 'Rp 10.000.000'],
      ],
      'pendirian-yayasan' => [
        ['label' => 'Yayasan Umum', 'desc' => 'Paket Standar', 'price' => 'Rp 6.500.000'],
        ['label' => 'Yayasan SPPG', 'desc' => 'Paket Standar', 'price' => 'Rp 7.500.000'],
      ],
      'penyelia-halal' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 8.500.000'],
      ],
      'pkp' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 2.000.000'],
      ],
      'riksa-uji' => [
        ['label' => 'Pesawat Uap dan Bejana Tekan', 'desc' => 'Berkala: Rp 4.000.000', 'price' => 'Baru: Rp 4.500.000'],
        ['label' => 'Pesawat Tenaga dan Produksi', 'desc' => 'Berkala: Rp 4.000.000', 'price' => 'Baru: Rp 4.500.000'],
        ['label' => 'Pesawat Angkat dan Angkut', 'desc' => 'Berkala: Rp 4.000.000', 'price' => 'Baru: Rp 4.500.000'],
        ['label' => 'Instalasi Listrik dan Penyalur Petir', 'desc' => 'Berkala: Rp 4.000.000', 'price' => 'Baru: Rp 4.500.000'],
        ['label' => 'Riksa Uji Elevator dan Eskalator', 'desc' => 'Berkala: Rp 4.000.000', 'price' => 'Baru: Rp 4.500.000'],
        ['label' => 'Riksa Uji Instalasi Proteksi Kebakaran', 'desc' => 'Berkala: Rp 4.000.000', 'price' => 'Baru: Rp 4.500.000'],
      ],
      'sbujk-jasa-konsultan' => [
        ['label' => 'Kecil', 'desc' => null, 'price' => 'Rp 1.000.000'],
        ['label' => 'Menengah', 'desc' => null, 'price' => 'Rp 4.500.000'],
        ['label' => 'Besar PMDN', 'desc' => null, 'price' => 'Rp 10.000.000'],
        ['label' => 'Besar PMA / KP-BUJKA', 'desc' => null, 'price' => 'Rp 21.000.000'],
        ['label' => 'Spesialis PMDN', 'desc' => null, 'price' => 'Rp 10.000.000'],
        ['label' => 'Spesialis PMA / KP BUJKA', 'desc' => null, 'price' => 'Rp 21.000.000'],
      ],
      'sbujk-pekerjaan-konstruksi' => [
        ['label' => 'Kecil', 'desc' => null, 'price' => 'Rp 1.000.000'],
        ['label' => 'Menengah', 'desc' => null, 'price' => 'Rp 4.500.000'],
        ['label' => 'Besar PMDN', 'desc' => null, 'price' => 'Rp 10.000.000'],
        ['label' => 'Besar PMA / KP-BUJKA', 'desc' => null, 'price' => 'Rp 21.000.000'],
        ['label' => 'Spesialis PMDN', 'desc' => null, 'price' => 'Rp 10.000.000'],
        ['label' => 'Spesialis PMA / KP BUJKA', 'desc' => null, 'price' => 'Rp 21.000.000'],
      ],
      'sbujk-terintegrasi' => [
        ['label' => 'Kecil', 'desc' => null, 'price' => 'Rp 1.000.000'],
        ['label' => 'Menengah', 'desc' => null, 'price' => 'Rp 4.500.000'],
        ['label' => 'Besar PMDN', 'desc' => null, 'price' => 'Rp 10.000.000'],
        ['label' => 'Besar PMA / KP-BUJKA', 'desc' => null, 'price' => 'Rp 21.000.000'],
        ['label' => 'Spesialis PMDN', 'desc' => null, 'price' => 'Rp 10.000.000'],
        ['label' => 'Spesialis PMA / KP BUJKA', 'desc' => null, 'price' => 'Rp 21.000.000'],
      ],
      'sertifikasi-chef' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 4.500.000'],
      ],
      'sertifikasi-haccp' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 7.000.000'],
      ],
      'sertifikat-halal' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 21.000.000'],
      ],
      'sertifikat-hsp' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 4.000.000'],
      ],
      'simpk' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 100.000'],
      ],
      'skk-konstruksi' => [
        ['label' => 'Jenjang 9', 'desc' => null, 'price' => 'Rp 4.500.000'],
        ['label' => 'Jenjang 8', 'desc' => null, 'price' => 'Rp 3.500.000'],
        ['label' => 'Jenjang 7', 'desc' => null, 'price' => 'Rp 2.500.000'],
        ['label' => 'Jenjang 7 Fresh Graduate', 'desc' => null, 'price' => 'Rp 1.700.000'],
        ['label' => 'Jenjang 6', 'desc' => null, 'price' => 'Rp 2.000.000'],
        ['label' => 'Jenjang 5', 'desc' => null, 'price' => 'Rp 1.900.000'],
        ['label' => 'Jenjang 4', 'desc' => null, 'price' => 'Rp 1.800.000'],
        ['label' => 'Jenjang 3', 'desc' => null, 'price' => 'Rp 1.700.000'],
        ['label' => 'Jenjang 2', 'desc' => null, 'price' => 'Rp 1.600.000'],
        ['label' => 'Jenjang 1', 'desc' => null, 'price' => 'Rp 1.500.000'],
      ],
      'slhs' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 11.000.000'],
      ],
      'slo' => [
        ['label' => 'Daya 450 VA', 'desc' => 'Instalasi daya terkecil', 'price' => 'Rp 100.000'],
        ['label' => 'Daya 197.000 VA', 'desc' => 'Instalasi daya besar', 'price' => 'Rp 4.000.000'],
      ],
      'smk3' => [
        ['label' => '64 Kriteria (Awal)', 'desc' => 'Belum termasuk akomodasi kunjungan audit', 'price' => 'Rp 16.000.000'],
        ['label' => '122 Kriteria (Transisi)', 'desc' => 'Belum termasuk akomodasi kunjungan audit', 'price' => 'Rp 18.500.000'],
        ['label' => '166 Kriteria (Lanjutan)', 'desc' => 'Belum termasuk akomodasi kunjungan audit', 'price' => 'Rp 21.000.000'],
      ],
      'tour-leader' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 6.000.000'],
      ],
      'wlkp' => [
        ['label' => 'Paket Standar', 'desc' => null, 'price' => 'Rp 2.000.000'],
      ],
    ];
  }
}