<?php

namespace App\Http\Controllers;

use App\Models\Painting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class ReviewController extends Controller
{
    public function store(Request $request, Painting $painting)
    {
        abort_unless($painting->status === 'published', 404);

        $validated = $request->validate([
            'guest_name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:2000',
        ]);

        if (Auth::check()) {
            $validated['user_id'] = Auth::id();
            $validated['guest_name'] = Auth::user()->name;
            $validated['email'] = Auth::user()->email;
        } else {
            $validated['guest_name'] = $validated['guest_name'] ?? 'Guest';
        }

        $validated['ip_hash'] = hash(
            'sha256',
            $request->ip() . config('app.key')
        );

        $painting->reviews()->create($validated);

        return back()->with(
            'success',
            'Thank you! Your review has been submitted for approval.'
        );
    }
}