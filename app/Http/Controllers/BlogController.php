<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Daftar semua artikel (dengan search & filter kategori)
     */
    public function index(Request $request)
    {
        $query = Blog::published()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title',   'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('blogCategory', fn ($q) => $q->where('slug', $categorySlug));
        }

        $blogs = $query->with('blogCategory')->paginate(9)->withQueryString();

        $categories = BlogCategory::whereHas('blogs', fn ($q) => $q->published())
            ->orderBy('name')
            ->get();

        return view('blogs.index', compact('blogs', 'categories'));
    }

    /**
     * Detail satu artikel
     */
    public function show(Blog $blog)
    {
        abort_unless($blog->is_published, 404);

        // Artikel terkait (kategori sama, max 4)
        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->when($blog->category_id, fn ($q) => $q->where('category_id', $blog->category_id))
            ->latest()
            ->limit(4)
            ->get();

        // Fallback: artikel terbaru jika terkait < 2
        if ($relatedBlogs->count() < 2) {
            $relatedBlogs = Blog::published()
                ->where('id', '!=', $blog->id)
                ->latest()
                ->limit(4)
                ->get();
        }

        $categories = BlogCategory::whereHas('blogs', fn ($q) => $q->published())
            ->orderBy('name')
            ->get();

        return view('blogs.show', compact('blog', 'relatedBlogs', 'categories'));
    }
}