<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Painting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CartController extends Controller
{
    private function getCart(Request $request): Cart
    {
        $identity = Auth::check()
            ? ['user_id' => Auth::id()]
            : ['session_id' => $request->session()->getId()];

        return Cart::firstOrCreate(
            array_merge($identity, ['status' => 'active'])
        );
    }

    public function index(Request $request)
    {
        $cart = $this->getCart($request);

        $cart->load('items.painting.primaryImage');

        $subtotal = $cart->items->sum(
            fn ($item) => $item->unit_price * $item->quantity
        );

        return view('cart.index', compact('cart', 'subtotal'));
    }

    public function add(Request $request, Painting $painting)
    {
        abort_unless(
            $painting->status === 'published' &&
            $painting->is_available &&
            $painting->stock > 0,
            404
        );

        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:20',
        ]);

        $quantity = $validated['quantity'] ?? 1;

        if ($quantity > $painting->stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart = $this->getCart($request);

        $item = $cart->items()
            ->where('painting_id', $painting->id)
            ->first();

        $newQuantity = ($item?->quantity ?? 0) + $quantity;

        if ($newQuantity > $painting->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        if ($item) {
            $item->update([
                'quantity' => $newQuantity,
                'unit_price' => $painting->discount_price ?? $painting->price,
            ]);
        } else {
            $cart->items()->create([
                'painting_id' => $painting->id,
                'quantity' => $quantity,
                'unit_price' => $painting->discount_price ?? $painting->price,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Painting added to your cart.');
    }

    public function update(Request $request, CartItem $item)
{
    $validated = $request->validate([
        'quantity' => 'required|integer|min:1|max:20',
    ]);

    $cart = $this->getCart($request);

    abort_unless($item->cart_id === $cart->id, 403);

    $painting = Painting::findOrFail($item->painting_id);

    if (
        !$painting->is_available ||
        $painting->status !== 'published' ||
        $painting->stock < $validated['quantity']
    ) {
        return back()->with(
            'error',
            'Requested quantity is not available.'
        );
    }

    $item->quantity = $validated['quantity'];
    $item->unit_price = $painting->discount_price ?? $painting->price;
    $item->save();

    return back()->with('success', 'Cart updated.');
}

    public function remove(Request $request, CartItem $item)
    {
        $cart = $this->getCart($request);

        abort_unless($item->cart_id === $cart->id, 403);

        $item->delete();

        return back()->with('success', 'Item removed from your cart.');
    }
}