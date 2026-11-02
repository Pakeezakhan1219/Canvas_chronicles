<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['painting', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
        ]);

        $review->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Review status updated.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }

    public function reply(Request $request, Review $review)
{
    $validated = $request->validate([
        'admin_reply' => ['required', 'string', 'max:5000'],
    ]);

    $review->update([
        'admin_reply' => $validated['admin_reply'],
        'admin_id' => Auth::id(),
        'admin_replied_at' => now(),
    ]);

    return back()->with('success', 'Reply saved successfully.');
}

}