
@extends('layouts.store')

@section('title', 'Shopping Cart | Canvas Chronicles')

@section('content')

{{-- PAGE BANNER --}}
<section class="bg-[#45513D] text-[#F8F4EC]">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-14 sm:py-20 text-center">

        <p class="text-xs uppercase tracking-[0.35em] text-[#E9DFC9] mb-4">
            Your Selected Artworks
        </p>

        <h1 class="font-['Cormorant_Garamond'] text-5xl sm:text-6xl md:text-7xl">
            Shopping Cart
        </h1>

        <div class="flex justify-center items-center gap-3 mt-5 text-[#D6BC91]">
            <span>✦</span>
            <span class="w-12 h-px bg-[#D6BC91]"></span>
            <span>✦</span>
        </div>

        <p class="text-sm text-[#E9DFC9] mt-5">
            Your favourite pieces, gathered in one place.
        </p>

    </div>
</section>


{{-- CART CONTENT --}}
<section class="bg-[#F8F4EC] min-h-[60vh] py-12 sm:py-16">

    <div class="max-w-7xl mx-auto px-5 sm:px-8">

        @if($cart && $cart->items->count())

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-12">

                {{-- CART ITEMS --}}
                <div class="lg:col-span-2">

                    <div class="flex items-center justify-between mb-7">
                        <div>
                            <p class="text-xs uppercase tracking-[0.25em] text-[#B18A50] mb-2">
                                Your Selection
                            </p>

                            <h2 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl text-[#292522]">
                                Cart Items
                            </h2>
                        </div>

                        <span class="text-xs text-[#81786D]">
                            {{ $cart->items->count() }}
                            {{ $cart->items->count() === 1 ? 'Item' : 'Items' }}
                        </span>
                    </div>


                    <div class="space-y-5">

                        @foreach($cart->items as $item)

                            @if($item->painting)

                                @php
                                    $painting = $item->painting;
                                    $itemSubtotal = $item->unit_price * $item->quantity;
                                    $unavailable = !$painting->is_available || $painting->stock <= 0;
                                    $stockExceeded = $item->quantity > $painting->stock;
                                @endphp

                                <article class="bg-white border border-[#E9DFC9] rounded-2xl p-4 sm:p-5">

                                    <div class="flex flex-col sm:flex-row gap-5">

                                        {{-- IMAGE --}}
                                        <a href="{{ route('paintings.show', $painting) }}"
                                           class="w-full sm:w-36 aspect-[4/4] sm:aspect-square flex-shrink-0 rounded-xl overflow-hidden bg-[#E9DFC9]">

                                            @if($painting->primaryImage)
                                                <img
                                                    src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                                    alt="{{ $painting->title }}"
                                                    class="w-full h-full object-cover"
                                                >
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[#B18A50] text-4xl">
                                                    ✦
                                                </div>
                                            @endif

                                        </a>


                                        {{-- ITEM INFORMATION --}}
                                        <div class="flex-1 min-w-0 flex flex-col justify-between">

                                            <div>

                                                <div class="flex justify-between gap-3">

                                                    <div class="min-w-0">

                                                        @if($painting->category)
                                                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#B18A50] mb-2">
                                                                {{ $painting->category->name }}
                                                            </p>
                                                        @endif

                                                        <a href="{{ route('paintings.show', $painting) }}">
                                                            <h3 class="font-['Cormorant_Garamond'] text-2xl sm:text-3xl text-[#292522] leading-tight hover:text-[#45513D]">
                                                                {{ $painting->title }}
                                                            </h3>
                                                        </a>

                                                    </div>

                                                    {{-- REMOVE --}}
                                                    <form action="{{ url('/cart/items/' . $item->id) }}"
                                                          method="POST">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                aria-label="Remove item"
                                                                title="Remove item"
                                                                class="text-[#81786D] hover:text-red-700 text-2xl leading-none">
                                                            ×
                                                        </button>

                                                    </form>

                                                </div>


                                                <p class="text-sm text-[#81786D] mt-3">
                                                    Rs. {{ number_format($item->unit_price, 0) }} each
                                                </p>

                                                @if($unavailable)
                                                    <p class="text-xs text-red-700 mt-2">
                                                        This painting is currently unavailable.
                                                    </p>
                                                @elseif($stockExceeded)
                                                    <p class="text-xs text-red-700 mt-2">
                                                        Only {{ $painting->stock }} available. Please update your quantity.
                                                    </p>
                                                @endif

                                            </div>


                                            {{-- QUANTITY AND SUBTOTAL --}}
                                            <div class="flex flex-wrap items-end justify-between gap-4 mt-5">

                                                <form action="{{ url('/cart/items/' . $item->id) }}"
                                                      method="POST"
                                                      class="flex items-center gap-3">

                                                    @csrf
                                                    @method('PATCH')

                                                    <label class="text-xs text-[#81786D]">
                                                        Quantity
                                                    </label>

                                                    <input
                                                        type="number"
                                                        name="quantity"
                                                        min="1"
                                                        max="{{ max(1, $painting->stock) }}"
                                                        value="{{ $item->quantity }}"
                                                        class="w-20 rounded-lg border border-[#E9DFC9] bg-[#F8F4EC] px-3 py-2 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-1 focus:ring-[#B18A50]"
                                                    >

                                                    <button type="submit"
                                                            class="text-xs text-[#45513D] underline underline-offset-4 hover:text-[#B18A50]">
                                                        Update
                                                    </button>

                                                </form>


                                                <div class="text-right">
                                                    <p class="text-[10px] uppercase tracking-widest text-[#81786D] mb-1">
                                                        Subtotal
                                                    </p>

                                                    <p class="text-base font-semibold text-[#45513D]">
                                                        Rs. {{ number_format($itemSubtotal, 0) }}
                                                    </p>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </article>

                            @endif

                        @endforeach

                    </div>


                    {{-- CONTINUE SHOPPING --}}
                    <a href="{{ route('paintings.index') }}"
                       class="inline-flex items-center gap-3 mt-8 text-xs uppercase tracking-widest text-[#45513D] hover:text-[#B18A50]">
                        <span>←</span>
                        Continue Shopping
                    </a>

                </div>


                {{-- ORDER SUMMARY --}}
                <aside>

                    <div class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sm:p-8 lg:sticky lg:top-24">

                        <p class="text-xs uppercase tracking-[0.25em] text-[#B18A50] mb-3">
                            Your Purchase
                        </p>

                        <h2 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl text-[#292522]">
                            Order Summary
                        </h2>

                        <div class="flex items-center gap-3 my-6 text-[#B18A50]">
                            <span>✦</span>
                            <span class="flex-1 h-px bg-[#E9DFC9]"></span>
                            <span>✦</span>
                        </div>


                        <div class="space-y-4 text-sm">

                            <div class="flex justify-between gap-3">
                                <span class="text-[#81786D]">Items</span>
                                <span class="text-[#292522]">
                                    {{ $cart->items->count() }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-[#81786D]">Subtotal</span>
                                <span class="text-[#292522] font-medium">
                                    Rs. {{ number_format($subtotal, 0) }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-[#81786D]">Shipping</span>
                                <span class="text-[#45513D]">
                                    Calculated at checkout
                                </span>
                            </div>

                        </div>


                        <div class="border-t border-[#E9DFC9] mt-6 pt-6">

                            <div class="flex justify-between items-center gap-3">
                                <span class="font-['Cormorant_Garamond'] text-2xl text-[#292522]">
                                    Total
                                </span>

                                <span class="text-xl font-semibold text-[#45513D]">
                                    Rs. {{ number_format($subtotal, 0) }}
                                </span>
                            </div>

                            <p class="text-[11px] text-[#81786D] mt-3 leading-5">
                                Shipping charges, if applicable, will be calculated during checkout.
                            </p>

                        </div>


                        @php
                            $hasInvalidItems = $cart->items->contains(function ($item) {
                                return !$item->painting
                                    || !$item->painting->is_available
                                    || $item->painting->stock <= 0
                                    || $item->quantity > $item->painting->stock;
                            });
                        @endphp

                        @if($hasInvalidItems)

                            <div class="mt-7 bg-[#F8F4EC] rounded-lg p-4">
                                <p class="text-xs text-red-700 leading-5">
                                    Please remove unavailable items or correct their quantities before checkout.
                                </p>
                            </div>

                        @else

                            <a href="{{ url('/checkout') }}"
                               class="block text-center w-full mt-7 bg-[#45513D] text-white py-4 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                                Proceed to Checkout →
                            </a>

                        @endif


                        <div class="mt-6 flex items-center justify-center gap-2 text-[#81786D]">
                            <span class="text-[#B18A50]">✦</span>
                            <p class="text-[10px] uppercase tracking-widest">
                                Thank you for supporting handmade art
                            </p>
                        </div>

                    </div>

                </aside>

            </div>

        @else

            {{-- EMPTY CART --}}
            <div class="max-w-2xl mx-auto bg-white border border-[#E9DFC9] rounded-2xl text-center px-6 py-16 sm:py-24">

                <div class="w-20 h-20 rounded-full bg-[#F8F4EC] flex items-center justify-center mx-auto">
                    <span class="text-4xl text-[#B18A50]">✦</span>
                </div>

                <h2 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl text-[#292522] mt-7">
                    Your Cart is Empty
                </h2>

                <p class="text-sm text-[#81786D] max-w-md mx-auto mt-3 leading-7">
                    It looks like you haven't selected any artwork yet.
                    Explore our collection and discover something beautiful for your space.
                </p>

                <a href="{{ route('paintings.index') }}"
                   class="inline-block mt-8 bg-[#45513D] text-white px-8 py-4 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                    Explore Paintings
                </a>

            </div>

        @endif

    </div>

</section>

@endsection
