<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Artikel-artikel yang masuk kategori ini.
     */
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }
}