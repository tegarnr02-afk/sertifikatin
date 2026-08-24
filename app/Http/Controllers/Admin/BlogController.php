<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
  public function index(Request $request)
  {
    $query = Blog::latest();

    if ($search = $request->input('search')) {
      $query->where(fn($q) => $q->where('title', 'like', "%$search%")
        ->orWhere('category', 'like', "%$search%"));
    }
    if ($request->filled('status')) {
      $query->where('is_published', $request->input('status') === 'published');
    }

    $blogs = $query->paginate(15)->withQueryString();
    $categories = Blog::distinct()->whereNotNull('category')->pluck('category')->sort()->values();

    return view('admin.blogs.index', compact('blogs', 'categories'));
  }

  public function create()
  {
    $categories = BlogCategory::orderBy('name')->get();
    return view('admin.blogs.create', compact('categories'));
  }

  public function store(StoreBlogRequest $request)
  {
    $data = $request->validated();
    $data['is_published'] = $request->boolean('is_published');

    if (!empty($data['category_id'])) {
      $data['category'] = BlogCategory::find($data['category_id'])?->name;
    }

    if ($request->hasFile('image')) {
      $data['image'] = $request->file('image')->store('blogs', 'public_direct');
    }

    Blog::create($data);
    return redirect()->route('admin.blogs.index')
      ->with('success', 'Artikel berhasil ditambahkan.');
  }

  public function edit(Blog $blog)
  {
    $categories = BlogCategory::orderBy('name')->get();
    return view('admin.blogs.edit', compact('blog', 'categories'));
  }

  public function update(UpdateBlogRequest $request, Blog $blog)
  {
    $data = $request->validated();
    $data['is_published'] = $request->boolean('is_published');

    if (array_key_exists('category_id', $data)) {
      $data['category'] = $data['category_id']
        ? BlogCategory::find($data['category_id'])?->name
        : null;
    }

    if ($request->hasFile('image')) {
      if ($blog->image && !Str::startsWith($blog->image, 'http')) {
        Storage::disk('public_direct')->delete($blog->image);
      }
      $data['image'] = $request->file('image')->store('blogs', 'public_direct');
    } elseif ($request->boolean('remove_image')) {
      if ($blog->image && !Str::startsWith($blog->image, 'http')) {
        Storage::disk('public_direct')->delete($blog->image);
      }
      $data['image'] = null;
    }

    $blog->update($data);
    return redirect()->route('admin.blogs.index')
      ->with('success', 'Artikel berhasil diperbarui.');
  }

  public function destroy(Blog $blog)
  {
    if ($blog->image && !Str::startsWith($blog->image, 'http')) {
      Storage::disk('public_direct')->delete($blog->image);
    }
    $blog->delete();
    return redirect()->route('admin.blogs.index')
      ->with('success', 'Artikel berhasil dihapus.');
  }

  public function toggleStatus(Blog $blog)
  {
    $blog->update([
      'is_published' => !$blog->is_published,
    ]);

    return back()->with('success', 'Status artikel diperbarui.');
  }

  /**
   * Upload gambar yang disisipkan ke dalam konten artikel (Quill editor).
   * Dipanggil via AJAX dari toolbar image handler, mengembalikan URL publik.
   */
  public function uploadContentImage(Request $request)
  {
    $request->validate([
      'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120', // max 5MB
    ]);

    $path = $request->file('image')->store('blogs/content', 'public_direct');

    return response()->json([
      'url' => asset('uploads/' . $path),
    ]);
  }
}