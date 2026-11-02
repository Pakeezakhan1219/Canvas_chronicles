
@extends('layouts.admin')

@section('title', 'Customer Details')
@section('page-heading', 'Customer Details')

@section('content')
<div class="space-y-6">

    {{-- Back Button --}}
    <div>
        <a href="{{ route('admin.customers.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#80613B] hover:text-[#45513D]">
            ← Back to Customers
        </a>
    </div>

    {{-- Customer Profile --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl p-6 sm:p-8">

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">

            <div class="w-20 h-20 rounded-full bg-[#EEE5D7] text-[#45513D] flex items-center justify-center text-3xl font-semibold">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>

            <div class="flex-1">
                <h2 class="text-2xl font-semibold text-[#292522]">
                    {{ $customer->name }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $customer->email }}
                </p>

                <span class="inline-block mt-3 px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                    Customer
                </span>
            </div>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-8 pt-6 border-t border-[#EEE5D7]">

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Customer ID</p>
                <p class="font-medium text-[#292522] mt-1">#{{ $customer->id }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Registration Date</p>
                <p class="font-medium text-[#292522] mt-1">
                    {{ $customer->created_at->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Email Address</p>
                <p class="font-medium text-[#292522] mt-1 break-all">
                    {{ $customer->email }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Total Orders</p>
                <p class="font-medium text-[#292522] mt-1">
                    {{ $customer->orders->count() }}
                </p>
            </div>

        </div>
    </div>

    {{-- Order History --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl overflow-hidden">

        <div class="p-6 border-b border-[#EEE5D7]">
            <h2 class="text-xl font-semibold text-[#292522]">Order History</h2>
            <p class="text-sm text-gray-500 mt-1">
                All orders placed by this customer.
            </p>
        </div>

        @if($customer->orders->count())

            @php
                $statusColors = [
                    'completed' => 'bg-green-100 text-green-800',
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];

                $paymentColors = [
                    'paid' => 'bg-green-100 text-green-800',
                    'pending' => 'bg-yellow-100 text-yellow-800',
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Order</th>
                            <th class="px-6 py-4 font-semibold">Date</th>
                            <th class="px-6 py-4 font-semibold">Total</th>
                            <th class="px-6 py-4 font-semibold">Order Status</th>
                            <th class="px-6 py-4 font-semibold">Payment</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">

                        @foreach($customer->orders as $order)
                            <tr class="hover:bg-[#F8F4EC]/60 transition">

                                <td class="px-6 py-4 font-medium text-[#292522] whitespace-nowrap">
                                    #{{ $order->id }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $order->placed_at
                                        ? \Illuminate\Support\Carbon::parse($order->placed_at)->format('d M Y')
                                        : '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-[#45513D] whitespace-nowrap">
                                    Rs. {{ number_format((float) $order->total, 2) }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'unknown')) }}
                                    </span>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        @else

            <div class="text-center py-16 px-6">
                <div class="text-4xl mb-4">🛍️</div>

                <h3 class="text-lg font-semibold text-[#292522]">
                    No orders yet
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    This customer has not placed any orders.
                </p>
            </div>

        @endif

    </div>

</div>
@endsection
