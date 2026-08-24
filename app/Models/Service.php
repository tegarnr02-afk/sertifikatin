<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
  protected $fillable = [
    'name',
    'slug',
    'category_id', // ganti dari 'category'
    'short_description',
    'description',
    'icon',
    'featured_image',
    'benefits',
    'steps',
    'requirements',
    'status',
    'sort_order',
    'prices',
  ];

  protected $casts = [
    'benefits' => 'array',
    'steps' => 'array',
    'requirements' => 'array',
    'sort_order' => 'integer',
    'prices' => 'array',
  ];

  // ─── Relasi ──────────────────────────────────────────────────────
  public function category()
  {
    return $this->belongsTo(Category::class);
  }

  // ─── Scopes ──────────────────────────────────────────────────────
  public function scopeActive($query)
  {
    return $query->where('status', 'active');
  }

  public function scopeByCategory($query, string $categoryName)
  {
    return $query->whereHas('category', fn($q) => $q->where('name', $categoryName));
  }

  // ─── Accessors ───────────────────────────────────────────────────
  /**
   * URL gambar layanan.
   * - URL external (https://...) → digunakan langsung
   * - Path uploads → asset('uploads/' . path)
   * - Null → placeholder
   */
  public function getImageUrlAttribute(): string
  {
    if ($this->featured_image && Str::startsWith($this->featured_image, 'http')) {
      return $this->featured_image;
    }
    if ($this->featured_image) {
      return asset('uploads/' . $this->featured_image);
    }
    return 'https://placehold.co/800x420/2563eb/ffffff?text=' . urlencode($this->name);
  }

  // ─── Route model binding ─────────────────────────────────────────
  public function getRouteKeyName(): string
  {
    return 'slug';
  }

  // ─── Auto-generate slug ──────────────────────────────────────────
  protected static function boot()
  {
    parent::boot();

    static::creating(function ($service) {
      if (empty($service->slug)) {
        $service->slug = static::generateUniqueSlug($service->name);
      }
    });
  }

  public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
  {
    $slug = Str::slug($name);
    $query = static::where('slug', $slug);
    if ($ignoreId) {
      $query->where('id', '!=', $ignoreId);
    }

    $count = 1;
    $base = $slug;
    while ($query->exists()) {
      $slug = $base . '-' . ++$count;
      $query = static::where('slug', $slug);
      if ($ignoreId) {
        $query->where('id', '!=', $ignoreId);
      }
    }

    return $slug;
  }
}