<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Painting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest('placed_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'payments', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'confirmed',
                    'processing',
                    'shipped',
                    'delivered',
                    'cancelled',
                ]),
            ],
        ]);

        DB::transaction(function () use ($validated, $order) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['status'];

            if ($order->status === 'cancelled' && $newStatus !== 'cancelled') {
                abort(422, 'A cancelled order cannot be reopened automatically.');
            }

            if ($newStatus === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->painting_id) {
                        $painting = Painting::whereKey($item->painting_id)
                            ->lockForUpdate()
                            ->first();

                        if ($painting) {
                            $painting->increment('stock', $item->quantity);

                            if ($painting->stock > 0) {
                                $painting->update(['is_available' => true]);
                            }
                        }
                    }
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Order status updated.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => [
                'required',
                Rule::in(['pending', 'paid', 'failed', 'refunded']),
            ],
            'transaction_id' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $order) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order->update([
                'payment_status' => $validated['payment_status'],
            ]);

            $payment = Payment::where('order_id', $order->id)
                ->latest('id')
                ->first();

            if ($payment) {
                $payment->update([
                    'status' => match ($validated['payment_status']) {
                        'paid' => 'completed',
                        'failed' => 'failed',
                        'refunded' => 'refunded',
                        default => 'pending',
                    },
                    'transaction_id' => $validated['transaction_id']
                        ?? $payment->transaction_id,
                    'paid_at' => $validated['payment_status'] === 'paid'
                        ? ($payment->paid_at ?? now())
                        : null,
                ]);
            }
        });

        return back()->with('success', 'Payment status updated.');
    }
}