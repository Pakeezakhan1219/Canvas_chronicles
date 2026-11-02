<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Painting;
use App\Models\Order;
use App\Models\User;
use App\Models\Review;
use App\Models\ChatConversation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'paintings' => Painting::count(),
            'published_paintings' => Painting::where('status', 'published')->count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'conversations' => ChatConversation::count(),
            'unread_messages' => ChatConversation::whereHas('messages', function ($query) {
                $query->where('sender_type', 'customer')
                      ->whereNull('read_at');
            })->count(),
        ];

        $recentOrders = Order::with('user')
            ->latest('placed_at')
            ->take(5)
            ->get();

        $recentReviews = Review::with('painting')
            ->latest()
            ->take(5)
            ->get();

        $recentConversations = ChatConversation::with('user')
            ->with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }])
            ->orderByDesc('last_message_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'recentReviews',
            'recentConversations'
        ));
    }
}
