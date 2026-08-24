<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Artisan command untuk update semua gambar blog ke Unsplash
 *
 * Jalankan: php artisan blogs:fix-images
 * Atau force update semua: php artisan blogs:fix-images --all
 */
class FixBlogImages extends Command
{
    protected $signature   = 'blogs:fix-images {--all : Update semua gambar, termasuk yang sudah Unsplash}';
    protected $description = 'Update gambar artikel blog yang bukan Unsplash menjadi gambar Unsplash sesuai kategori';

    private array $categoryImages = [
        'ISO' => [
            'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&q=80',
            'https://images.unsplash.com/photo-1507925921958-8a62f3d1a50d?w=800&q=80',
            'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&q=80',
            'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=800&q=80',
        ],
        'K3 & SMK3' => [
            'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=800&q=80',
            'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800&q=80',
            'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&q=80',
            'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=800&q=80',
        ],
        'Konstruksi' => [
            'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&q=80',
            'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=800&q=80',
            'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=800&q=80',
            'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80',
        ],
        'Pangan & Halal' => [
            'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800&q=80',
            'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800&q=80',
            'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=800&q=80',
            'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&q=80',
            'https://images.unsplash.com/photo-1581591524425-c7e0978865fc?w=800&q=80',
            'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=800&q=80',
        ],
        'Perizinan' => [
            'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=800&q=80',
            'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&q=80',
            'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&q=80',
            'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=800&q=80',
        ],
        'Artikel' => [
            'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800&q=80',
            'https://images.unsplash.com/photo-1507925921958-8a62f3d1a50d?w=800&q=80',
            'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&q=80',
        ],
    ];

    private array $fallback = [
        'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&q=80',
        'https://images.unsplash.com/photo-1507925921958-8a62f3d1a50d?w=800&q=80',
        'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=800&q=80',
        'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=800&q=80',
    ];

    public function handle(): int
    {
        $forceAll = $this->option('all');

        $query = DB::table('blogs');

        if (! $forceAll) {
            $query->where(function ($q) {
                $q->whereNull('image')
                  ->orWhere('image', '')
                  ->orWhere(function ($q2) {
                      $q2->whereNotLike('image', 'https://images.unsplash.com%')
                         ->whereNotLike('image', 'http://images.unsplash.com%');
                  });
            });
        }

        $blogs = $query->select('id', 'category', 'image')->get();

        if ($blogs->isEmpty()) {
            $this->info('✅ Semua gambar sudah menggunakan Unsplash. Tidak ada yang perlu diupdate.');
            return self::SUCCESS;
        }

        $this->info("🔄 Memperbarui {$blogs->count()} artikel...");
        $bar = $this->output->createProgressBar($blogs->count());
        $bar->start();

        foreach ($blogs as $blog) {
            $pool  = $this->categoryImages[$blog->category] ?? $this->fallback;
            $image = $pool[$blog->id % count($pool)];

            DB::table('blogs')
                ->where('id', $blog->id)
                ->update(['image' => $image]);

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ Selesai! {$blogs->count()} gambar artikel berhasil diperbarui ke Unsplash.");

        return self::SUCCESS;
    }
}