<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'category',
        'category_id',
        'image',
        'is_published',
    ];

    protected $casts = ['is_published' => 'boolean'];

    // ─── Relasi ──────────────────────────────────────────────────
    // Nama relasi sengaja "blogCategory", bukan "category" —
    // karena kolom "category" (string lama) sudah ada di tabel blogs,
    // dan Eloquent akan selalu mengutamakan kolom database
    // dibanding relasi jika namanya sama persis.
    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    // ─── Scopes ──────────────────────────────────────────────────
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // ─── Accessors ───────────────────────────────────────────────
    /** URL gambar artikel */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && Str::startsWith($this->image, 'http')) {
            return $this->image;
        }
        if ($this->image) {
            return asset('uploads/' . $this->image);
        }
        return 'https://via.placeholder.com/800x420/2563eb/ffffff?text=' . urlencode($this->title);
    }

    /** Share ke WhatsApp */
    public function getWhatsappShareUrlAttribute(): string
    {
        $url = route('blogs.show', $this->slug);
        $text = urlencode($this->title . ' ' . $url);
        return 'https://wa.me/?text=' . $text;
    }

    /** Share ke Facebook */
    public function getFacebookShareUrlAttribute(): string
    {
        return 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode(route('blogs.show', $this->slug));
    }

    /** Share ke Twitter / X */
    public function getTwitterShareUrlAttribute(): string
    {
        return 'https://twitter.com/intent/tweet?text='
            . urlencode($this->title)
            . '&url='
            . urlencode(route('blogs.show', $this->slug));
    }

    /** Estimasi waktu baca (menit) */
    public function getReadTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->content ?? '')) / 200));
    }

    // ─── Route model binding ─────────────────────────────────────
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}