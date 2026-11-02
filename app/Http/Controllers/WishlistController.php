<?php

namespace App\Http\Controllers;

use App\Models\Painting;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $query = Wishlist::with('painting.primaryImage')
            ->whereHas('painting', function ($q) {
                $q->where('status', 'published');
            });

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', $request->session()->getId());
        }

        $wishlists = $query->latest()->get();

        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request, Painting $painting)
    {
        abort_unless($painting->status === 'published', 404);

        $identity = Auth::check()
            ? ['user_id' => Auth::id()]
            : ['session_id' => $request->session()->getId()];

        $wishlist = Wishlist::where($identity)
            ->where('painting_id', $painting->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();

            return back()->with('success', 'Removed from your wishlist.');
        }

        Wishlist::create(array_merge($identity, [
            'painting_id' => $painting->id,
        ]));

        return back()->with('success', 'Added to your wishlist.');
    }
}