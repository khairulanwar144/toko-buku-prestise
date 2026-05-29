<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $categories    = Category::withCount('products')->get();
        $featuredBooks = Product::with('category')->where('is_active', true)->latest()->take(8)->get();
        $newArrivals   = Product::with('category')->where('is_active', true)->latest()->take(4)->get();

        return view('home', compact('categories', 'featuredBooks', 'newArrivals'));
    }

    public function serveImage($path)
    {
        $fullPath = 'covers/' . $path;
        if (!Storage::disk('public')->exists($fullPath)) {
            abort(404);
        }
        return response()->file(Storage::disk('public')->path($fullPath));
    }
}
