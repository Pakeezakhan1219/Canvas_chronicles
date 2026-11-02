
@extends('layouts.store')

@section('title', 'Checkout | Canvas Chronicles')

@section('content')
<div class="bg-[#F8F4EC] min-h-screen">

    {{-- Page heading --}}
    <section class="bg-[#EEE5D7] py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <p class="text-xs uppercase tracking-[0.3em] text-[#80613B] mb-3">
                Almost yours
            </p>

            <h1 class="font-serif text-4xl sm:text-5xl text-[#292522]">
                Checkout
            </h1>

            <p class="text-[#81786D] mt-3">
                Complete your delivery details to place your order.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-12">

        @if ($errors->any())
            <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-5 text-red-700">
                <p class="font-semibold mb-2">Please correct the following:</p>
                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/checkout') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- Delivery details --}}
                <div class="lg:col-span-2 space-y-8">

                    <section class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sm:p-8">
                        <div class="mb-7">
                            <p class="text-xs uppercase tracking-[0.25em] text-[#B18A50]">
                                Step 01
                            </p>
                            <h2 class="font-serif text-3xl text-[#292522] mt-2">
                                Delivery information
                            </h2>
                            <p class="text-sm text-[#81786D] mt-2">
                                Where should we deliver your artwork?
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            <div class="sm:col-span-2">
                                <label for="full_name"
                                    class="block text-sm font-medium text-[#292522] mb-2">
                                    Full name *
                                </label>
                                <input
                                    type="text"
                                    id="full_name"
                                    name="full_name"
                                    value="{{ old('full_name', auth()->user()->name) }}"
                                    required
                                    class="w-full rounded-xl border border-[#E9DFC9] bg-[#FDFBF7] px-4 py-3 focus:outline-none focus:border-[#B18A50]"
                                    placeholder="Enter your full name">
                            </div>

                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-[#292522] mb-2">
                                    Email address *
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', auth()->user()->email) }}"
                                    required
                                    class="w-full rounded-xl border border-[#E9DFC9] bg-[#FDFBF7] px-4 py-3 focus:outline-none focus:border-[#B18A50]"
                                    placeholder="you@example.com">
                            </div>

                            <div>
                                <label for="phone"
                                    class="block text-sm font-medium text-[#292522] mb-2">
                                    Phone number *
                                </label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    class="w-full rounded-xl border border-[#E9DFC9] bg-[#FDFBF7] px-4 py-3 focus:outline-none focus:border-[#B18A50]"
                                    placeholder="03XXXXXXXXX">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="shipping_address"
                                    class="block text-sm font-medium text-[#292522] mb-2">
                                    Complete delivery address *
                                </label>
                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="3"
                                    required
                                    class="w-full rounded-xl border border-[#E9DFC9] bg-[#FDFBF7] px-4 py-3 focus:outline-none focus:border-[#B18A50]"
                                    placeholder="House number, street, area, etc.">{{ old('shipping_address') }}</textarea>
                            </div>

                            <div>
                                <label for="city"
                                    class="block text-sm font-medium text-[#292522] mb-2">
                                    City *
                                </label>
                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    value="{{ old('city') }}"
                                    required
                                    class="w-full rounded-xl border border-[#E9DFC9] bg-[#FDFBF7] px-4 py-3 focus:outline-none focus:border-[#B18A50]"
                                    placeholder="Your city">
                            </div>

                            <div>
                                <label for="postal_code"
                                    class="block text-sm font-medium text-[#292522] mb-2">
                                    Postal code *
                                </label>
                                <input
                                    type="text"
                                    id="postal_code"
                                    name="postal_code"
                                    value="{{ old('postal_code') }}"
                                    required
                                    class="w-full rounded-xl border border-[#E9DFC9] bg-[#FDFBF7] px-4 py-3 focus:outline-none focus:border-[#B18A50]"
                                    placeholder="Postal code">
                            </div>

                        </div>
                    </section>

                    {{-- Payment method --}}
                    <section class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sm:p-8">

                        <div class="mb-7">
                            <p class="text-xs uppercase tracking-[0.25em] text-[#B18A50]">
                                Step 02
                            </p>
                            <h2 class="font-serif text-3xl text-[#292522] mt-2">
                                Payment method
                            </h2>
                            <p class="text-sm text-[#81786D] mt-2">
                                Choose how you would like to pay.
                            </p>
                        </div>

                        <div class="space-y-4">

                            <label class="flex items-start gap-4 border border-[#E9DFC9] rounded-xl p-5 cursor-pointer hover:border-[#B18A50] transition">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cod"
                                    {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                    required
                                    class="mt-1 accent-[#45513D]">

                                <div>
                                    <p class="font-medium text-[#292522]">
                                        Cash on Delivery
                                    </p>
                                    <p class="text-sm text-[#81786D] mt-1">
                                        Pay when your artwork arrives.
                                    </p>
                                </div>
                            </label>

                            <label class="flex items-start gap-4 border border-[#E9DFC9] rounded-xl p-5 cursor-pointer hover:border-[#B18A50] transition">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="bank_transfer"
                                    {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}
                                    class="mt-1 accent-[#45513D]">

                                <div>
                                    <p class="font-medium text-[#292522]">
                                        Bank Transfer
                                    </p>
                                    <p class="text-sm text-[#81786D] mt-1">
                                        Payment instructions can be confirmed with the store.
                                    </p>
                                </div>
                            </label>

                            <label class="flex items-start gap-4 border border-[#E9DFC9] rounded-xl p-5 cursor-pointer hover:border-[#B18A50] transition">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="online"
                                    {{ old('payment_method') === 'online' ? 'checked' : '' }}
                                    class="mt-1 accent-[#45513D]">

                                <div>
                                    <p class="font-medium text-[#292522]">
                                        Online Payment
                                    </p>
                                    <p class="text-sm text-[#81786D] mt-1">
                                        Online payment integration will be available once a payment gateway is configured.
                                    </p>
                                </div>
                            </label>

                        </div>
                    </section>

                </div>

                {{-- Order summary --}}
                <aside class="lg:col-span-1">
                    <div class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sticky top-24">

                        <h2 class="font-serif text-2xl text-[#292522] mb-6">
                            Your order
                        </h2>

                        <div class="space-y-5 mb-6">
                            @foreach ($cart->items as $item)
                                <div class="flex gap-4">

                                    <div class="w-20 h-24 rounded-lg overflow-hidden bg-[#EEE5D7] flex-shrink-0">
                                        <img
                                            src="{{ $item->painting->primaryImage
                                                ? asset('storage/' . $item->painting->primaryImage->image_path)
                                                : asset('images/placeholder.jpg') }}"
                                            alt="{{ $item->painting->title }}"
                                            class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-serif text-lg text-[#292522] leading-tight">
                                            {{ $item->painting->title }}
                                        </h3>

                                        <p class="text-xs text-[#81786D] mt-1">
                                            Quantity: {{ $item->quantity }}
                                        </p>

                                        <p class="text-sm font-semibold text-[#45513D] mt-2">
                                            Rs. {{ number_format($item->unit_price * $item->quantity, 2) }}
                                        </p>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-[#E9DFC9] pt-5 space-y-3">

                            <div class="flex justify-between text-sm text-[#81786D]">
                                <span>Subtotal</span>
                                <span>Rs. {{ number_format($subtotal, 2) }}</span>
                            </div>

                            <div class="flex justify-between text-sm text-[#81786D]">
                                <span>Shipping</span>
                                <span>Confirmed by store</span>
                            </div>

                            <div class="border-t border-[#E9DFC9] pt-4 flex justify-between items-center">
                                <span class="font-medium text-[#292522]">Order subtotal</span>
                                <span class="font-serif text-2xl text-[#45513D]">
                                    Rs. {{ number_format($subtotal, 2) }}
                                </span>
                            </div>

                        </div>

                        <button
                            type="submit"
                            class="w-full mt-7 bg-[#45513D] hover:bg-[#35402F] text-white py-4 rounded-full text-sm tracking-widest uppercase transition">
                            Place order
                        </button>

                        <p class="text-xs text-center text-[#81786D] leading-relaxed mt-4">
                            By placing your order, you confirm that your delivery information is correct.
                        </p>

                        <a href="{{ url('/cart') }}"
                            class="block text-center text-sm text-[#80613B] hover:underline mt-5">
                            ← Return to cart
                        </a>

                    </div>
                </aside>

            </div>
        </form>
    </div>
</div>
@endsection
