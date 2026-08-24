<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Service;

class DashboardController extends Controller
{
  public function index()
  {
    $stats = [
      'total_services' => Service::count(),
      'active_services' => Service::where('status', 'active')->count(),
      'total_blogs' => Blog::count(),
      'published_blogs' => Blog::where('is_published', true)->count(),
      'draft_blogs' => Blog::where('is_published', false)->count(),
    ];

    $recentServices = Service::with('category')->latest()->limit(5)->get();
    $recentBlogs = Blog::latest()->limit(5)->get();

    return view('admin.dashboard.index', compact('stats', 'recentServices', 'recentBlogs'));
  }
}