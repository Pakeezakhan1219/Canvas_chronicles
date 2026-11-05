<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Painting;
use App\Models\PaintingView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaintingController extends Controller
{
    public function index(Request $request)
{
    // Get active categories for the sidebar
    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    // Only show published paintings
    $query = Painting::with(['primaryImage', 'category'])
        ->where('status', 'published');

    // CATEGORY FILTER
    if ($request->filled('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    // SEARCH FILTER
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // AVAILABILITY FILTER
    if ($request->availability === 'available') {

        $query->where('is_available', true)
              ->where('stock', '>', 0);

    } elseif ($request->availability === 'unavailable') {

        $query->where(function ($q) {
            $q->where('is_available', false)
              ->orWhere('stock', '<=', 0);
        });

    }

    // AVAILABLE ARTWORKS FIRST
    $query->orderByRaw("
        CASE
            WHEN is_available = 1 AND stock > 0 THEN 0
            ELSE 1
        END ASC
    ");

    // SORTING
    switch ($request->sort) {

        case 'price_low':
            $query->orderByRaw(
                'COALESCE(discount_price, price) ASC'
            );
            break;

        case 'price_high':
            $query->orderByRaw(
                'COALESCE(discount_price, price) DESC'
            );
            break;

        case 'oldest':
            $query->oldest();
            break;

        default:
            $query->latest();
            break;
    }

    // PAGINATION
    $paintings = $query->paginate(12)->withQueryString();

    return view('paintings.index', compact(
        'paintings',
        'categories'
    ));
}

    public function show(Request $request, Painting $painting)
    {
        abort_unless($painting->status === 'published', 404);

        $painting->load('images', 'primaryImage', 'category');

        $visitorHash = hash('sha256', $request->session()->getId());

        PaintingView::firstOrCreate(
            [
                'painting_id' => $painting->id,
                'visitor_hash' => $visitorHash,
            ],
            [
                'user_id' => Auth::id(),
                'viewed_at' => now(),
            ]
        );

        $relatedPaintings = Painting::with('primaryImage')
            ->where('status', 'published')
            ->where('category_id', $painting->category_id)
            ->where('id', '!=', $painting->id)
            ->latest()
            ->take(4)
            ->get();

        $reviews = $painting->reviews()
            ->where('status', 'approved')
            ->latest()
            ->paginate(5);

        return view('paintings.show', compact(
            'painting',
            'relatedPaintings',
            'reviews'
        ));
    }
  
}