
@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')

@section('content')
<div class="space-y-6">

    {{-- Back Button --}}
    <div>
        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#80613B] hover:text-[#45513D]">
            ← Back to Orders
        </a>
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

        $paymentColors = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            'refunded' => 'bg-purple-100 text-purple-800',
        ];
    @endphp

    {{-- Order Header --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <p class="text-sm text-gray-500">Order Number</p>
                <h2 class="text-2xl font-semibold text-[#292522] mt-1">
                    {{ $order->order_number ?? '#' . $order->id }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Placed on
                    {{ $order->placed_at?->format('d M Y, h:i A') ?? 'Date unavailable' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-2 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>

                <span class="px-3 py-2 rounded-full text-xs font-semibold {{ $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'unknown')) }}
                </span>
            </div>

        </div>
    </div>

    {{-- Customer and Shipping Information --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Customer --}}
        <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
            <h3 class="text-lg font-semibold text-[#292522] mb-5">
                Customer Information
            </h3>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Customer Name</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->full_name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Email Address</p>
                    <p class="text-sm font-medium text-[#292522] mt-1 break-all">
                        {{ $order->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Phone Number</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->phone ?? 'Not provided' }}
                    </p>
                </div>

                @if($order->user)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Customer Account</p>
                        <a href="{{ route('admin.customers.show', $order->user) }}"
                           class="text-sm font-medium text-[#80613B] hover:underline mt-1 inline-block">
                            View Customer Profile →
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Shipping --}}
        <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
            <h3 class="text-lg font-semibold text-[#292522] mb-5">
                Shipping Information
            </h3>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Shipping Address</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->shipping_address ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">City</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->city ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">State / Province</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->state ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Postal Code</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->postal_code ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Country</p>
                    <p class="text-sm font-medium text-[#292522] mt-1">
                        {{ $order->country ?? 'Not provided' }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Order Items --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl overflow-hidden">

        <div class="p-6 border-b border-[#EEE5D7]">
            <h3 class="text-lg font-semibold text-[#292522]">Order Items</h3>
            <p class="text-sm text-gray-500 mt-1">
                {{ $order->items->count() }} item(s) in this order.
            </p>
        </div>

        @if($order->items->count())

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Painting</th>
                            <th class="px-6 py-4 font-semibold">Quantity</th>
                            <th class="px-6 py-4 font-semibold">Unit Price</th>
                            <th class="px-6 py-4 font-semibold">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4 min-w-[200px]">

                                        @if($item->painting_image)
                                            <img
                                                src="{{ asset('storage/' . $item->painting_image) }}"
                                                alt="{{ $item->painting_title }}"
                                                class="w-16 h-16 rounded-lg object-cover border border-[#EEE5D7]"
                                            >
                                        @else
                                            <div class="w-16 h-16 rounded-lg bg-[#F8F4EC] flex items-center justify-center text-2xl">
                                                🎨
                                            </div>
                                        @endif

                                        <span class="font-medium text-[#292522]">
                                            {{ $item->painting_title }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $item->quantity }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    Rs. {{ number_format((float) $item->unit_price, 2) }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-[#45513D] whitespace-nowrap">
                                    Rs. {{ number_format((float) $item->subtotal, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <div class="text-center py-12 px-6 text-sm text-gray-500">
                No items found for this order.
            </div>
        @endif

        {{-- Price Summary --}}
        <div class="border-t border-[#EEE5D7] p-6">
            <div class="max-w-sm ml-auto space-y-3">

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-[#292522]">
                        Rs. {{ number_format((float) $order->subtotal, 2) }}
                    </span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Shipping Cost</span>
                    <span class="font-medium text-[#292522]">
                        Rs. {{ number_format((float) $order->shipping_cost, 2) }}
                    </span>
                </div>

                @if((float) $order->discount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Discount</span>
                        <span class="font-medium text-green-700">
                            - Rs. {{ number_format((float) $order->discount, 2) }}
                        </span>
                    </div>
                @endif

                <div class="flex justify-between items-center border-t border-[#EEE5D7] pt-4">
                    <span class="text-lg font-semibold text-[#292522]">Order Total</span>
                    <span class="text-xl font-bold text-[#45513D]">
                        Rs. {{ number_format((float) $order->total, 2) }}
                    </span>
                </div>

            </div>
        </div>

    </div>

    {{-- Customer and Admin Notes --}}
    @if($order->customer_notes || $order->admin_notes)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            @if($order->customer_notes)
                <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-[#292522] mb-3">
                        Customer Notes
                    </h3>
                    <p class="text-sm text-gray-600 whitespace-pre-line">
                        {{ $order->customer_notes }}
                    </p>
                </div>
            @endif

            @if($order->admin_notes)
                <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-[#292522] mb-3">
                        Admin Notes
                    </h3>
                    <p class="text-sm text-gray-600 whitespace-pre-line">
                        {{ $order->admin_notes }}
                    </p>
                </div>
            @endif

        </div>
    @endif

    {{-- Payment History --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl overflow-hidden">

        <div class="p-6 border-b border-[#EEE5D7]">
            <h3 class="text-lg font-semibold text-[#292522]">Payment Information</h3>
        </div>

        @if($order->payments->count())

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Method</th>
                            <th class="px-6 py-4 font-semibold">Gateway</th>
                            <th class="px-6 py-4 font-semibold">Transaction ID</th>
                            <th class="px-6 py-4 font-semibold">Amount</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Paid At</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">
                        @foreach($order->payments as $payment)
                            <tr>
                                <td class="px-6 py-4 text-sm text-[#292522]">
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $payment->gateway ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $payment->transaction_id ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-[#45513D] whitespace-nowrap">
                                    Rs. {{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $paymentColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $payment->paid_at?->format('d M Y, h:i A') ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <div class="text-center py-12 px-6 text-sm text-gray-500">
                No payment records found.
            </div>
        @endif

    </div>

    {{-- Update Status Forms --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Order Status --}}
        <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
            <h3 class="text-lg font-semibold text-[#292522] mb-2">
                Update Order Status
            </h3>

            <p class="text-sm text-gray-500 mb-5">
                Change the current order progress.
            </p>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')

                <label for="status" class="block text-sm font-medium text-[#292522] mb-2">
                    Order Status
                </label>

                <select name="status" id="status"
                        class="w-full rounded-lg border border-[#EEE5D7] px-4 py-3 text-sm mb-4 focus:border-[#45513D] focus:ring-[#45513D]">

                    @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach

                </select>

                <button type="submit"
                        class="w-full sm:w-auto px-5 py-3 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2F] transition">
                    Update Order Status
                </button>
            </form>
        </div>

        {{-- Payment Status --}}
        <div class="bg-white border border-[#EEE5D7] rounded-xl p-6">
            <h3 class="text-lg font-semibold text-[#292522] mb-2">
                Update Payment Status
            </h3>

            <p class="text-sm text-gray-500 mb-5">
                Update the payment record for this order.
            </p>

            <form action="{{ route('admin.orders.payment', $order) }}" method="POST">
                @csrf
                @method('PATCH')

                <label for="payment_status" class="block text-sm font-medium text-[#292522] mb-2">
                    Payment Status
                </label>

                <select name="payment_status" id="payment_status"
                        class="w-full rounded-lg border border-[#EEE5D7] px-4 py-3 text-sm mb-4 focus:border-[#45513D] focus:ring-[#45513D]">

                    @foreach(['pending', 'paid', 'failed', 'refunded'] as $paymentStatus)
                        <option value="{{ $paymentStatus }}" @selected(old('payment_status', $order->payment_status) === $paymentStatus)>
                            {{ ucfirst($paymentStatus) }}
                        </option>
                    @endforeach

                </select>

                <label for="transaction_id" class="block text-sm font-medium text-[#292522] mb-2">
                    Transaction ID (optional)
                </label>

                <input
                    type="text"
                    name="transaction_id"
                    id="transaction_id"
                    value="{{ old('transaction_id') }}"
                    placeholder="Enter transaction ID"
                    class="w-full rounded-lg border border-[#EEE5D7] px-4 py-3 text-sm mb-4 focus:border-[#45513D] focus:ring-[#45513D]"
                >

                <button type="submit"
                        class="w-full sm:w-auto px-5 py-3 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2F] transition">
                    Update Payment
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
