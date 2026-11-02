<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower($validated['email'])],
            [
                'is_active' => true,
                'subscribed_at' => now(),
            ]
        );

        return back()->with(
            'success',
            'Thank you for subscribing to our newsletter!'
        );
    }
}