<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * MigrateUploadsToPublic
 *
 * Memindahkan semua file lama dari storage/app/public/ ke public/uploads/
 * dengan struktur subfolder yang sama persis, sehingga path di database
 * (misal "services/gambar.jpg" atau "blogs/artikel.jpg") tetap valid
 * setelah migrasi ke disk 'public_direct'.
 *
 * Jalankan SEKALI di local sebelum deploy ke production:
 *   php artisan uploads:migrate
 *
 * Lalu upload isi folder public/uploads/ ke server (via FTP/cPanel).
 */
class MigrateUploadsToPublic extends Command
{
  protected $signature = 'uploads:migrate
                                {--dry-run : Tampilkan daftar file tanpa benar-benar memindahkan}
                                {--no-delete : Copy saja, jangan hapus file asli}';

  protected $description = 'Pindahkan file lama dari storage/app/public ke public/uploads (sekali jalan, untuk migrasi ke shared hosting)';

  public function handle(): int
  {
    $src = storage_path('app/public');
    $dest = public_path('uploads');

    if (!File::isDirectory($src)) {
      $this->error("Folder sumber tidak ditemukan: {$src}");
      return self::FAILURE;
    }

    $dryRun = $this->option('dry-run');
    $noDelete = $this->option('no-delete');

    $files = File::allFiles($src);

    if (empty($files)) {
      $this->info('Tidak ada file di storage/app/public yang perlu dipindahkan.');
      return self::SUCCESS;
    }

    $this->info(sprintf(
      "%s %d file dari storage/app/public → public/uploads ...",
      $dryRun ? '[DRY RUN] Akan memindahkan' : 'Memindahkan',
      count($files)
    ));

    $moved = 0;
    $errors = 0;

    foreach ($files as $file) {
      // Path relatif terhadap folder sumber, mis. "services/abc.jpg"
      $relativePath = $file->getRelativePathname();
      $destPath = $dest . DIRECTORY_SEPARATOR . $relativePath;
      $destDir = dirname($destPath);

      if ($dryRun) {
        $this->line("  [DRY] {$relativePath}");
        $moved++;
        continue;
      }

      try {
        if (!File::isDirectory($destDir)) {
          File::makeDirectory($destDir, 0755, true);
        }

        File::copy($file->getRealPath(), $destPath);

        if (!$noDelete) {
          File::delete($file->getRealPath());
        }

        $this->line("  ✓ {$relativePath}");
        $moved++;
      } catch (\Throwable $e) {
        $this->error("  ✗ {$relativePath}: {$e->getMessage()}");
        $errors++;
      }
    }

    // Hapus subfolder kosong yang tersisa di storage/app/public
    if (!$dryRun && !$noDelete) {
      $this->cleanEmptyDirs($src);
    }

    $this->newLine();
    $this->info(sprintf(
      'Selesai. Berhasil: %d | Gagal: %d',
      $moved,
      $errors
    ));

    if ($dryRun) {
      $this->warn('Mode dry-run: tidak ada file yang benar-benar dipindahkan.');
    }

    return $errors > 0 ? self::FAILURE : self::SUCCESS;
  }

  /** Hapus rekursif semua subdirektori kosong di $dir, biarkan $dir itu sendiri. */
  private function cleanEmptyDirs(string $dir): void
  {
    foreach (File::directories($dir) as $subdir) {
      $this->cleanEmptyDirs($subdir);
      if (empty(File::allFiles($subdir)) && empty(File::directories($subdir))) {
        File::deleteDirectory($subdir);
      }
    }
  }
}
