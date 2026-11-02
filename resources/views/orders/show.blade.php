
@extends('layouts.store')

@section('title', 'Order Details | Canvas Chronicles')

@section('content')
<div class="min-h-screen bg-[#F8F4EC]">

    {{-- Page heading --}}
    <section class="bg-[#EEE5D7] py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <p class="text-xs uppercase tracking-[0.3em] text-[#80613B] mb-3">
                Your purchase
            </p>

            <h1 class="font-serif text-4xl sm:text-5xl text-[#292522]">
                Order Details
            </h1>

            <p class="text-[#81786D] mt-3">
                Thank you for choosing Canvas Chronicles.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-12">

        {{-- Back link and order number --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <a href="{{ url('/my-orders') }}"
                class="text-sm text-[#80613B] hover:underline">
                ← Back to my orders
            </a>

            <p class="text-sm text-[#81786D]">
                Order number:
                <span class="font-semibold text-[#292522]">
                    #{{ $order->order_number }}
                </span>
            </p>
        </div>

        @php
            $statusColors = [
                'pending' => 'bg-yellow-100 text-yellow-800',
                'confirmed' => 'bg-blue-100 text-blue-800',
                'processing' => 'bg-purple-100 text-purple-800',
                'shipped' => 'bg-indigo-100 text-indigo-800',
                'delivered' => 'bg-green-100 text-green-800',
                'cancelled' => 'bg-red-100 text-red-800',
            ];

            $statusClass = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700';

            $progressSteps = [
                'pending' => 1,
                'confirmed' => 2,
                'processing' => 3,
                'shipped' => 4,
                'delivered' => 5,
            ];

            $currentStep = $progressSteps[$order->status] ?? 0;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main order information --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Order status --}}
                <section class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sm:p-8">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#B18A50]">
                                Current order status
                            </p>

                            <h2 class="font-serif text-3xl text-[#292522] mt-2">
                                {{ ucfirst($order->status) }}
                            </h2>

                            <p class="text-sm text-[#81786D] mt-2">
                                Placed on
                                {{ $order->placed_at
                                    ? $order->placed_at->format('d M Y, h:i A')
                                    : $order->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit px-5 py-2 rounded-full text-sm font-medium {{ $statusClass }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    @if ($order->status !== 'cancelled')

                        <div class="mt-10">
                            <div class="flex justify-between text-xs text-[#81786D] mb-3">
                                <span>Order progress</span>
                                <span>{{ $currentStep }} of 5</span>
                            </div>

                            <div class="flex items-center">
                                @foreach (['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered'] as $index => $step)
                                    @php
                                        $stepNumber = $index + 1;
                                        $completed = $currentStep >= $stepNumber;
                                    @endphp

                                    <div class="flex items-center {{ $index < 4 ? 'flex-1' : '' }}">
                                        <div class="flex flex-col items-center">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold
                                                {{ $completed ? 'bg-[#45513D] text-white' : 'bg-[#EEE5D7] text-[#81786D]' }}">
                                                {{ $completed ? '✓' : $stepNumber }}
                                            </div>

                                            <span class="text-[10px] sm:text-xs text-[#81786D] mt-2 text-center">
                                                {{ $step }}
                                            </span>
                                        </div>

                                        @if ($index < 4)
                                            <div class="h-[2px] flex-1 mx-1 mb-5
                                                {{ $currentStep > $stepNumber ? 'bg-[#45513D]' : 'bg-[#E9DFC9]' }}">
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    @else
                        <div class="mt-6 rounded-xl bg-red-50 border border-red-100 p-4">
                            <p class="text-sm text-red-700">
                                This order has been cancelled.
                            </p>
                        </div>
                    @endif

                </section>

                {{-- Purchased artwork --}}
                <section class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sm:p-8">

                    <h2 class="font-serif text-3xl text-[#292522] mb-7">
                        Your artwork
                    </h2>

                    <div class="space-y-6">

                        @foreach ($order->items as $item)
                            <div class="flex gap-4 sm:gap-6">

                                <div class="w-24 h-28 sm:w-28 sm:h-32 rounded-xl overflow-hidden bg-[#EEE5D7] flex-shrink-0">
                                    <img
                                        src="{{ $item->painting_image
                                            ? asset('storage/' . $item->painting_image)
                                            : asset('images/placeholder.jpg') }}"
                                        alt="{{ $item->painting_title }}"
                                        class="w-full h-full object-cover">
                                </div>

                                <div class="flex-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div>
                                        <h3 class="font-serif text-xl sm:text-2xl text-[#292522]">
                                            {{ $item->painting_title }}
                                        </h3>

                                        <p class="text-sm text-[#81786D] mt-2">
                                            Quantity: {{ $item->quantity }}
                                        </p>

                                        <p class="text-sm text-[#81786D] mt-1">
                                            Unit price: Rs. {{ number_format($item->unit_price, 2) }}
                                        </p>
                                    </div>

                                    <p class="font-semibold text-[#45513D]">
                                        Rs. {{ number_format($item->subtotal, 2) }}
                                    </p>
                                </div>

                            </div>

                            @if (!$loop->last)
                                <div class="border-t border-[#E9DFC9]"></div>
                            @endif
                        @endforeach

                    </div>

                </section>

                {{-- Delivery address --}}
                <section class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sm:p-8">

                    <div class="flex items-center gap-3 mb-6">
                        <span class="text-2xl text-[#B18A50]">⌖</span>
                        <h2 class="font-serif text-2xl text-[#292522]">
                            Delivery address
                        </h2>
                    </div>

                    <p class="font-semibold text-[#292522]">
                        {{ $order->full_name }}
                    </p>

                    <p class="text-sm text-[#81786D] mt-2 leading-relaxed">
                        {{ $order->shipping_address }}<br>
                        {{ $order->city }}
                        @if ($order->state)
                            , {{ $order->state }}
                        @endif
                        @if ($order->postal_code)
                            , {{ $order->postal_code }}
                        @endif
                        <br>
                        {{ $order->country }}
                    </p>

                    <div class="border-t border-[#E9DFC9] mt-5 pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                Email
                            </p>
                            <p class="text-sm text-[#292522] mt-1 break-all">
                                {{ $order->email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                Phone
                            </p>
                            <p class="text-sm text-[#292522] mt-1">
                                {{ $order->phone }}
                            </p>
                        </div>
                    </div>

                </section>

            </div>

            {{-- Order summary --}}
            <aside class="lg:col-span-1">

                <div class="bg-white border border-[#E9DFC9] rounded-2xl p-6 sticky top-24">

                    <h2 class="font-serif text-2xl text-[#292522] mb-6">
                        Order summary
                    </h2>

                    <div class="space-y-4 text-sm">

                        <div class="flex justify-between text-[#81786D]">
                            <span>Subtotal</span>
                            <span>Rs. {{ number_format($order->subtotal, 2) }}</span>
                        </div>

                        <div class="flex justify-between text-[#81786D]">
                            <span>Shipping</span>
                            <span>Rs. {{ number_format($order->shipping_cost, 2) }}</span>
                        </div>

                        @if ($order->discount > 0)
                            <div class="flex justify-between text-[#45513D]">
                                <span>Discount</span>
                                <span>- Rs. {{ number_format($order->discount, 2) }}</span>
                            </div>
                        @endif

                        <div class="border-t border-[#E9DFC9] pt-5 flex justify-between items-center">
                            <span class="font-semibold text-[#292522]">
                                Total
                            </span>

                            <span class="font-serif text-2xl text-[#45513D]">
                                Rs. {{ number_format($order->total, 2) }}
                            </span>
                        </div>

                    </div>

                    <div class="border-t border-[#E9DFC9] mt-6 pt-6 space-y-4">

                        <div>
                            <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                Payment method
                            </p>
                            <p class="text-sm font-medium text-[#292522] mt-1">
                                {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                Payment status
                            </p>

                            @php
                                $paymentColors = [
                                    'pending' => 'text-yellow-700',
                                    'paid' => 'text-green-700',
                                    'failed' => 'text-red-700',
                                    'refunded' => 'text-purple-700',
                                ];
                            @endphp

                            <p class="text-sm font-semibold mt-1 {{ $paymentColors[$order->payment_status] ?? 'text-[#292522]' }}">
                                {{ ucfirst($order->payment_status) }}
                            </p>
                        </div>

                    </div>

                    <a href="{{ url('/my-orders') }}"
                        class="block text-center w-full mt-7 bg-[#45513D] hover:bg-[#35402F] text-white rounded-full py-4 text-sm tracking-wider transition">
                        Back to my orders
                    </a>

                </div>

            </aside>

        </div>

    </div>
</div>
@endsection
