<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bagikan daftar kategori beserta layanan aktifnya (diurutkan sesuai sort_order)
        // ke partial navbar, supaya kategori/layanan baru otomatis muncul tanpa edit blade.
        // View target: resources/views/components/navbar.blade.php
        // (sesuai dengan pemanggilan @include('components.navbar') di layout utama)
        View::composer('components.navbar', function ($view) {
            $categories = Category::with(['services' => function ($query) {
                $query->where('status', 'active')->orderBy('sort_order')->orderBy('name');
            }])
                ->orderBy('name')
                ->get()
                ->filter(fn($category) => $category->services->isNotEmpty())
                ->values();

            $view->with('navCategories', $categories);
        });
    }
}