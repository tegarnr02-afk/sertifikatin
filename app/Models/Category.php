<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Semua layanan yang memakai kategori ini.
     */
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Cari kategori berdasarkan nama, atau buat baru kalau belum ada.
     * Dipakai saat admin mengetik nama kategori baru di form Tambah Layanan.
     */
    public static function findOrCreateByName(string $name): self
    {
        $name = trim($name);

        return static::firstOrCreate(
            ['name' => $name],
            ['slug' => \Illuminate\Support\Str::slug($name)]
        );
    }
}