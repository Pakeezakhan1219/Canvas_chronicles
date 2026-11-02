
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Admin Dashboard')

@section('content')

    <!-- WELCOME -->
    <div class="mb-8">
        <h1 class="heading text-3xl md:text-4xl text-[#45513D] font-semibold">
            Welcome back, {{ auth()->user()->name ?? 'Admin' }}!
        </h1>

        <p class="text-[#81796E] mt-2">
            Here's what's happening with your art store today.
        </p>
    </div>


    <!-- MAIN STATISTICS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        <!-- PAINTINGS -->
        <div class="bg-white rounded-2xl border border-[#E9DDCB] p-6 shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-[#827A70]">Total Paintings</p>

                    <h2 class="heading text-3xl font-bold mt-2">
                        {{ $stats['paintings'] }}
                    </h2>

                    <p class="text-xs text-[#45513D] mt-2">
                        {{ $stats['published_paintings'] }} published
                    </p>
                </div>

                <div class="w-12 h-12 rounded-full bg-[#EEE5D7] flex items-center justify-center text-2xl">
                    🎨
                </div>
            </div>
        </div>


        <!-- ORDERS -->
        <div class="bg-white rounded-2xl border border-[#E9DDCB] p-6 shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-[#827A70]">Total Orders</p>

                    <h2 class="heading text-3xl font-bold mt-2">
                        {{ $stats['orders'] }}
                    </h2>

                    <p class="text-xs text-amber-700 mt-2">
                        {{ $stats['pending_orders'] }} pending
                    </p>
                </div>

                <div class="w-12 h-12 rounded-full bg-[#F5E8CE] flex items-center justify-center text-2xl">
                    🛍️
                </div>
            </div>
        </div>


        <!-- CUSTOMERS -->
        <div class="bg-white rounded-2xl border border-[#E9DDCB] p-6 shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-[#827A70]">Customers</p>

                    <h2 class="heading text-3xl font-bold mt-2">
                        {{ $stats['customers'] }}
                    </h2>

                    <p class="text-xs text-[#45513D] mt-2">
                        Registered customers
                    </p>
                </div>

                <div class="w-12 h-12 rounded-full bg-[#E8EBD9] flex items-center justify-center text-2xl">
                    ♙
                </div>
            </div>
        </div>


        <!-- REVENUE -->
        <div class="bg-white rounded-2xl border border-[#E9DDCB] p-6 shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-[#827A70]">Total Revenue</p>

                    <h2 class="heading text-2xl font-bold mt-2">
                        Rs. {{ number_format((float) $stats['revenue']) }}
                    </h2>

                    <p class="text-xs text-[#45513D] mt-2">
                        From paid orders
                    </p>
                </div>

                <div class="w-12 h-12 rounded-full bg-[#EEE5D7] flex items-center justify-center text-2xl">
                    ₨
                </div>
            </div>
        </div>

    </div>


    <!-- SECONDARY STATISTICS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-9">

        <div class="bg-[#45513D] text-white rounded-2xl p-6">
            <p class="text-sm text-white/70">Categories</p>

            <h2 class="heading text-3xl mt-2">
                {{ $stats['categories'] }}
            </h2>
        </div>

        <div class="bg-[#EEE5D7] rounded-2xl p-6">
            <p class="text-sm text-[#81796E]">Pending Reviews</p>

            <h2 class="heading text-3xl text-[#45513D] mt-2">
                {{ $stats['pending_reviews'] }}
            </h2>
        </div>

        <a href="{{ route('admin.chat.index') }}"
           class="bg-[#F3E4C9] rounded-2xl p-6 hover:shadow-md transition">

            <p class="text-sm text-[#81796E]">Customer Messages</p>

            <h2 class="heading text-3xl text-[#45513D] mt-2">
                View Inbox
            </h2>

            <p class="text-xs text-[#81796E] mt-2">
                Open customer conversations →
            </p>
        </a>

    </div>


    <!-- RECENT ORDERS -->
    <section class="bg-white rounded-2xl border border-[#E9DDCB] shadow-sm overflow-hidden">

        <div class="p-5 border-b border-[#E9DDCB] flex flex-wrap justify-between items-center gap-3">

            <h2 class="heading text-xl font-semibold text-[#45513D]">
                Recent Orders
            </h2>

            <a href="{{ route('admin.orders.index') }}"
               class="text-sm text-[#A17A40] font-semibold hover:underline">
                View all →
            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-[#F8F4EC] text-[#81796E]">
                    <tr>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#EEE5D7]">

                    @forelse($recentOrders as $order)

                        <tr class="hover:bg-[#FCFAF6]">

                            <td class="px-5 py-4">
                                <p class="font-semibold">
                                    {{ $order->user->name ?? 'Guest' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-[#81796E]">
                                {{ $order->placed_at
                                    ? $order->placed_at->timezone('Asia/Karachi')->format('d M Y')
                                    : $order->created_at->timezone('Asia/Karachi')->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rs. {{ number_format((float) $order->total) }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $order->status === 'completed'
                                        ? 'bg-green-100 text-green-700'
                                        : ($order->status === 'pending'
                                            ? 'bg-amber-100 text-amber-700'
                                            : 'bg-[#EEE5D7] text-[#45513D]') }}">

                                    {{ ucfirst($order->status ?? 'Unknown') }}

                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-[#91877A]">
                                No orders found yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
