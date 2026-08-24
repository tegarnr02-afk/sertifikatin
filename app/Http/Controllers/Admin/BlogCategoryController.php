<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('blogs')
            ->orderBy('name')
            ->get();

        return view('admin.blog-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:blog_categories,name'],
        ]);

        BlogCategory::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
        ]);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Kategori blog berhasil ditambahkan.');
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:blog_categories,name,' . $blogCategory->id],
        ]);

        $blogCategory->update([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name'], $blogCategory->id),
        ]);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Kategori blog berhasil diperbarui.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        $count = $blogCategory->blogs()->count();

        if ($count > 0) {
            return back()->with(
                'error',
                'Kategori "' . $blogCategory->name . '" masih dipakai oleh ' . $count . ' artikel. Pindahkan artikel ke kategori lain terlebih dahulu.'
            );
        }

        $blogCategory->delete();

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Kategori blog berhasil dihapus.');
    }

    /**
     * Generate slug unik dari nama kategori (skip id sendiri saat update).
     */
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (
            BlogCategory::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }
}