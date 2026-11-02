
@extends('layouts.admin')

@section('title', 'Manage Orders')
@section('page-heading', 'Manage Orders')

@section('content')
<div class="space-y-6">

    {{-- Page Heading --}}
    <div>
        <h2 class="text-xl font-semibold text-[#292522]">All Orders</h2>
        <p class="text-sm text-gray-500 mt-1">
            View and manage customer orders.
        </p>
    </div>

    {{-- Search and Filter --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl p-5">
        <form method="GET" action="{{ route('admin.orders.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-[#292522] mb-2">
                    Search Orders
                </label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Order number, customer name or email..."
                    class="w-full rounded-lg border border-[#EEE5D7] px-4 py-3 text-sm focus:border-[#45513D] focus:ring-[#45513D]"
                >
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-[#292522] mb-2">
                    Order Status
                </label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-[#EEE5D7] px-4 py-3 text-sm focus:border-[#45513D] focus:ring-[#45513D]"
                >
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmed</option>
                    <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                    <option value="shipped" @selected(request('status') === 'shipped')>Shipped</option>
                    <option value="delivered" @selected(request('status') === 'delivered')>Delivered</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>

            <div class="md:col-span-3 flex flex-wrap gap-3">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2F] transition">
                    Search Orders
                </button>

                <a href="{{ route('admin.orders.index') }}"
                   class="px-5 py-2.5 rounded-lg border border-[#EEE5D7] text-[#45513D] text-sm font-medium hover:bg-[#F8F4EC] transition">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl overflow-hidden">

        <div class="p-5 sm:p-6 border-b border-[#EEE5D7]">
            <h3 class="text-lg font-semibold text-[#292522]">Orders</h3>
            <p class="text-sm text-gray-500 mt-1">
                {{ $orders->total() }} order(s) found.
            </p>
        </div>

        @if($orders->count())

            @php
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'confirmed' => 'bg-blue-100 text-blue-800',
                    'processing' => 'bg-purple-100 text-purple-800',
                    'shipped' => 'bg-indigo-100 text-indigo-800',
                    'delivered' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];

                $paymentColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'paid' => 'bg-green-100 text-green-800',
                    'failed' => 'bg-red-100 text-red-800',
                    'refunded' => 'bg-purple-100 text-purple-800',
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                        <tr>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">Order</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">Customer</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">Date</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">Total</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">Order Status</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">Payment</th>
                            <th class="px-5 py-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">

                        @foreach($orders as $order)
                            <tr class="hover:bg-[#F8F4EC]/60 transition">

                                {{-- Order Number --}}
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-[#292522]">
                                        {{ $order->order_number ?? '#' . $order->id }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        ID: {{ $order->id }}
                                    </p>
                                </td>

                                {{-- Customer --}}
                                <td class="px-5 py-4">
                                    <p class="font-medium text-[#292522] whitespace-nowrap">
                                        {{ $order->full_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $order->email }}
                                    </p>
                                </td>

                                {{-- Date --}}
                                <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $order->placed_at
                                        ? \Illuminate\Support\Carbon::parse($order->placed_at)->format('d M Y')
                                        : '—' }}
                                </td>

                                {{-- Total --}}
                                <td class="px-5 py-4 text-sm font-semibold text-[#45513D] whitespace-nowrap">
                                    Rs. {{ number_format((float) $order->total, 2) }}
                                </td>

                                {{-- Order Status --}}
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>

                                {{-- Payment Status --}}
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'unknown')) }}
                                    </span>
                                </td>

                                {{-- View Button --}}
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-flex items-center px-4 py-2 rounded-lg bg-[#45513D] text-white text-xs font-medium hover:bg-[#343E2F] transition">
                                        View Details →
                                    </a>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-5 border-t border-[#EEE5D7]">
                {{ $orders->links() }}
            </div>

        @else

            <div class="text-center py-16 px-6">
                <div class="text-4xl mb-4">📦</div>

                <h3 class="text-lg font-semibold text-[#292522]">
                    No orders found
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    There are no orders matching your search or filter.
                </p>
            </div>

        @endif

    </div>

</div>
@endsection
