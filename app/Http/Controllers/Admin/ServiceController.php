<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
  public function index(Request $request)
  {
    $query = Service::query()->with('category')->orderBy('sort_order')->orderBy('name');

    if ($search = $request->query('search')) {
      $query->where(fn($q) => $q->where('name', 'like', "%$search%")
        ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%$search%")));
    }
    if ($category = $request->query('category')) {
      $query->whereHas('category', fn($c) => $c->where('name', $category));
    }

    $services = $query->paginate(15)->withQueryString();
    $categories = Category::orderBy('name')->pluck('name');

    return view('admin.services.index', compact('services', 'categories'));
  }

  public function create()
  {
    // Koleksi objek (id + name) dipakai oleh category-picker di form
    $categories = Category::orderBy('name')->get();
    return view('admin.services.create', compact('categories'));
  }

  public function store(StoreServiceRequest $request)
  {
    $data = $request->validated();
    $data['benefits'] = $this->parseLines($data['benefits'] ?? '');
    $data['steps'] = $this->parseLines($data['steps'] ?? '');
    $data['requirements'] = $this->parseLines($data['requirements'] ?? '');
    $data['prices'] = $this->parsePrices($data['prices'] ?? []);
    $data['sort_order'] = $data['sort_order'] ?? 0;
    $data['is_published'] = true;

    // category_id sudah tervalidasi (ada di tabel categories) dari dropdown

    if ($request->hasFile('featured_image')) {
      $data['featured_image'] = $request->file('featured_image')
        ->store('services', 'public_direct');
    }

    Service::create($data);
    return redirect()->route('admin.services.index')
      ->with('success', 'Layanan berhasil ditambahkan.');
  }

  public function edit(Service $service)
  {
    // Koleksi objek (id + name) dipakai oleh category-picker di form
    $categories = Category::orderBy('name')->get();
    return view('admin.services.edit', compact('service', 'categories'));
  }

  public function update(UpdateServiceRequest $request, Service $service)
  {
    $data = $request->validated();
    $data['benefits'] = $this->parseLines($data['benefits'] ?? '');
    $data['steps'] = $this->parseLines($data['steps'] ?? '');
    $data['requirements'] = $this->parseLines($data['requirements'] ?? '');
    $data['prices'] = $this->parsePrices($data['prices'] ?? []);
    $data['sort_order'] = $data['sort_order'] ?? 0;

    // category_id sudah tervalidasi (ada di tabel categories) dari dropdown

    // User menekan tombol hapus gambar (tanpa upload gambar baru)
    if ($request->boolean('remove_image') && !$request->hasFile('featured_image')) {
      if ($service->featured_image && !Str::startsWith($service->featured_image, 'http')) {
        Storage::disk('public_direct')->delete($service->featured_image);
      }
      $data['featured_image'] = null;
    }

    if ($request->hasFile('featured_image')) {
      // Hapus gambar lama jika bukan URL
      if ($service->featured_image && !Str::startsWith($service->featured_image, 'http')) {
        Storage::disk('public_direct')->delete($service->featured_image);
      }
      $data['featured_image'] = $request->file('featured_image')
        ->store('services', 'public_direct');
    }

    $service->update($data);
    return redirect()->route('admin.services.index')
      ->with('success', 'Layanan berhasil diperbarui.');
  }

  public function destroy(Service $service)
  {
    if ($service->featured_image && !Str::startsWith($service->featured_image, 'http')) {
      Storage::disk('public_direct')->delete($service->featured_image);
    }
    $service->delete();
    return redirect()->route('admin.services.index')
      ->with('success', 'Layanan berhasil dihapus.');
  }

  public function toggleStatus(Service $service)
  {
    $service->update([
      'status' => $service->status === 'active' ? 'inactive' : 'active',
    ]);
    return back()->with('success', 'Status layanan diperbarui.');
  }

  private function parseLines(?string $text): array
  {
    if (empty($text))
      return [];
    return array_values(array_filter(
      array_map('trim', explode("\n", $text))
    ));
  }

  private function parsePrices(array $prices): array
  {
    $result = [];
    foreach ($prices as $row) {
      $label = trim($row['label'] ?? '');
      $value = trim($row['price'] ?? '');
      // Buang baris yang label DAN value-nya kosong
      if ($label === '' && $value === '') {
        continue;
      }
      $result[] = [
        'label' => $label,
        'desc' => trim($row['desc'] ?? ''),
        'price' => $value,
        'note' => !empty($row['note']),
      ];
    }
    return array_values($result);
  }
}