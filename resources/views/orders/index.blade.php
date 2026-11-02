
@extends('layouts.store')

@section('title', 'My Orders | Canvas Chronicles')

@section('content')
<div class="min-h-screen bg-[#F8F4EC]">

    {{-- Page heading --}}
    <section class="bg-[#EEE5D7] py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <p class="text-xs uppercase tracking-[0.3em] text-[#80613B] mb-3">
                Your collection journey
            </p>

            <h1 class="font-serif text-4xl sm:text-5xl text-[#292522]">
                My Orders
            </h1>

            <p class="text-[#81786D] mt-3">
                Keep track of your artwork purchases and deliveries.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-12">

        {{-- Order count --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="font-serif text-2xl text-[#292522]">
                    Order history
                </h2>
                <p class="text-sm text-[#81786D] mt-1">
                    {{ $orders->total() }} {{ Str::plural('order', $orders->total()) }} placed
                </p>
            </div>

            <a href="{{ url('/paintings') }}"
                class="inline-flex items-center justify-center rounded-full bg-[#45513D] hover:bg-[#35402F] text-white px-6 py-3 text-sm transition">
                Explore artwork
            </a>
        </div>

        @if ($orders->count())

            <div class="space-y-6">

                @foreach ($orders as $order)
                    <article class="bg-white border border-[#E9DFC9] rounded-2xl overflow-hidden">

                        {{-- Order header --}}
                        <div class="bg-[#FDFBF7] border-b border-[#E9DFC9] px-5 sm:px-7 py-5">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-5">
                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                            Order number
                                        </p>
                                        <p class="font-semibold text-sm text-[#292522] mt-1">
                                            #{{ $order->order_number }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                            Order date
                                        </p>
                                        <p class="text-sm text-[#292522] mt-1">
                                            {{ $order->placed_at
                                                ? $order->placed_at->format('d M Y')
                                                : $order->created_at->format('d M Y') }}
                                        </p>
                                    </div>

                                    <div class="col-span-2 sm:col-span-1">
                                        <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                            Total amount
                                        </p>
                                        <p class="font-semibold text-sm text-[#45513D] mt-1">
                                            Rs. {{ number_format($order->total, 2) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2">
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
                                    @endphp

                                    <span class="px-4 py-2 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>

                            </div>
                        </div>

                        {{-- Order items --}}
                        <div class="px-5 sm:px-7 py-6">

                            <div class="space-y-5">
                                @foreach ($order->items as $item)
                                    <div class="flex items-center gap-4">

                                        <div class="w-20 h-24 sm:w-24 sm:h-28 rounded-xl overflow-hidden bg-[#EEE5D7] flex-shrink-0">
                                            <img
                                                src="{{ $item->painting_image
                                                    ? asset('storage/' . $item->painting_image)
                                                    : asset('images/placeholder.jpg') }}"
                                                alt="{{ $item->painting_title }}"
                                                class="w-full h-full object-cover">
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-serif text-xl text-[#292522]">
                                                {{ $item->painting_title }}
                                            </h3>

                                            <p class="text-sm text-[#81786D] mt-1">
                                                Quantity: {{ $item->quantity }}
                                            </p>

                                            <p class="text-sm font-medium text-[#45513D] mt-2">
                                                Rs. {{ number_format($item->subtotal, 2) }}
                                            </p>
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                            {{-- Footer --}}
                            <div class="border-t border-[#E9DFC9] mt-6 pt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                <div>
                                    <p class="text-xs uppercase tracking-wider text-[#81786D]">
                                        Payment
                                    </p>
                                    <p class="text-sm text-[#292522] mt-1">
                                        {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}
                                        · {{ ucfirst($order->payment_status) }}
                                    </p>
                                </div>

                                <a href="{{ url('/my-orders/' . $order->id) }}"
                                    class="inline-flex items-center justify-center border border-[#B18A50] text-[#80613B] hover:bg-[#45513D] hover:text-white hover:border-[#45513D] rounded-full px-6 py-3 text-sm transition">
                                    View order details →
                                </a>

                            </div>

                        </div>
                    </article>
                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $orders->links() }}
            </div>

        @else

            {{-- Empty state --}}
            <div class="bg-white border border-[#E9DFC9] rounded-2xl text-center px-6 py-16 sm:py-20">

                <div class="text-5xl text-[#B18A50] mb-5">✧</div>

                <h2 class="font-serif text-3xl text-[#292522]">
                    No orders yet
                </h2>

                <p class="text-[#81786D] mt-3 max-w-md mx-auto">
                    Your artwork collection journey starts here. Explore our paintings and find something special for your space.
                </p>

                <a href="{{ url('/paintings') }}"
                    class="inline-flex mt-7 bg-[#45513D] hover:bg-[#35402F] text-white rounded-full px-8 py-3 text-sm transition">
                    Discover paintings
                </a>

            </div>

        @endif

    </div>
</div>
@endsection
