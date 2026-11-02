<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Painting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Display checkout page.
     */
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('items.painting.primaryImage')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = $cart->items->sum(
            fn ($item) => $item->unit_price * $item->quantity
        );

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    /**
     * Place customer order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:1000',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,bank_transfer,online',
        ]);

        $order = DB::transaction(function () use ($validated) {

            // Lock the customer's active cart.
            $cart = Cart::where('user_id', Auth::id())
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $cart->load('items');

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $orderItems = [];
            $subtotal = 0;

            // Check stock and calculate prices again before ordering.
            foreach ($cart->items as $cartItem) {

                $painting = Painting::whereKey($cartItem->painting_id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$painting ||
                    $painting->status !== 'published' ||
                    !$painting->is_available ||
                    $painting->stock < $cartItem->quantity
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more paintings in your cart are no longer available in the requested quantity.',
                    ]);
                }

                $unitPrice = $painting->discount_price ?? $painting->price;

                $itemSubtotal = $unitPrice * $cartItem->quantity;

                $subtotal += $itemSubtotal;

                $primaryImage = $painting->primaryImage;

                $orderItems[] = [
                    'painting_id' => $painting->id,
                    'painting_title' => $painting->title,
                    'painting_image' => $primaryImage?->image_path,
                    'unit_price' => $unitPrice,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Shipping is currently free / confirmed separately.
            $shippingCost = 0;
            $discount = 0;
            $total = $subtotal + $shippingCost - $discount;

            // Create order.
            $order = Order::create([
                'order_number' => 'CC-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'user_id' => Auth::id(),

                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],

                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'country' => 'Pakistan',

                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,

                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',

                'placed_at' => now(),
            ]);

            // Create order item snapshots.
            foreach ($orderItems as $itemData) {

                OrderItem::create(array_merge(
                    ['order_id' => $order->id],
                    $itemData
                ));

                // Reduce painting stock.
                $painting = Painting::find($itemData['painting_id']);

                $painting->decrement('stock', $itemData['quantity']);
            }

            // Record payment information.
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'gateway' => $validated['payment_method'] === 'online'
                    ? 'not_configured'
                    : $validated['payment_method'],
                'amount' => $total,
                'status' => 'pending',
            ]);

            // Mark cart as converted.
            $cart->update([
                'status' => 'converted',
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Your order has been placed successfully!');
    }
}
