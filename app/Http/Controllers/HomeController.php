<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Painting;
use App\Models\Faq;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPaintings = Painting::with('primaryImage', 'category')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $latestPaintings = Painting::with('primaryImage', 'category')
            ->where('status', 'published')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();
        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('home', compact(
            'featuredPaintings',
            'latestPaintings',
            'categories',
            'faqs'
        ));
    }
}
