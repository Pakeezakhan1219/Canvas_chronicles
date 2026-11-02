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
        $query = Painting::with('primaryImage', 'category')
            ->where('status', 'published');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_low' => $query->orderBy('price'),
                'price_high' => $query->orderByDesc('price'),
                'oldest' => $query->oldest(),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $paintings = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)->get();

        return view('paintings.index', compact('paintings', 'categories'));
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