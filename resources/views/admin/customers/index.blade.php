
@extends('layouts.admin')

@section('title', 'Customers')
@section('page-heading', 'Manage Customers')

@section('content')
<div class="space-y-6">

    <div>
        <h2 class="text-xl font-semibold text-[#292522]">All Customers</h2>
        <p class="text-sm text-gray-500 mt-1">
            View and manage customers registered on Canvas Chronicles.
        </p>
    </div>

    {{-- Search --}}
    <div class="bg-white border border-[#EEE5D7] rounded-xl p-4">
        <form action="{{ route('admin.customers.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by customer name or email..."
                class="flex-1 rounded-lg border border-[#D8CEBE] px-4 py-3 text-sm focus:ring-2 focus:ring-[#45513D] focus:border-[#45513D] outline-none"
            >

            <button type="submit"
                    class="px-6 py-3 bg-[#45513D] text-white rounded-lg hover:bg-[#35402F] transition">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('admin.customers.index') }}"
                   class="px-6 py-3 text-center border border-[#D8CEBE] text-[#45513D] rounded-lg hover:bg-[#F8F4EC]">
                    Clear
                </a>
            @endif
        </form>
    </div>

    {{-- Customer Table --}}
    <div class="bg-white rounded-xl border border-[#EEE5D7] overflow-hidden">

        @if($customers->count())

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Email</th>
                            <th class="px-6 py-4 font-semibold">Orders</th>
                            <th class="px-6 py-4 font-semibold">Joined</th>
                            <th class="px-6 py-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">

                        @foreach($customers as $customer)
                            <tr class="hover:bg-[#F8F4EC]/60 transition">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3 min-w-[180px]">

                                        <div class="w-11 h-11 rounded-full bg-[#EEE5D7] text-[#45513D] flex items-center justify-center font-semibold">
                                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-semibold text-[#292522]">
                                                {{ $customer->name }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                Customer #{{ $customer->id }}
                                            </p>
                                        </div>

                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $customer->email }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#F8F4EC] text-[#45513D] text-sm font-medium">
                                        {{ $customer->orders_count }}
                                        {{ $customer->orders_count == 1 ? 'Order' : 'Orders' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $customer->created_at->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.customers.show', $customer) }}"
                                       class="text-sm font-medium text-[#80613B] hover:text-[#45513D]">
                                        View Details →
                                    </a>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-[#EEE5D7]">
                {{ $customers->links() }}
            </div>

        @else

            <div class="text-center py-16 px-6">
                <div class="text-4xl mb-4">👥</div>

                <h3 class="text-lg font-semibold text-[#292522]">
                    No customers found
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    @if(request('search'))
                        Try searching with a different name or email.
                    @else
                        Customers will appear here when they register.
                    @endif
                </p>
            </div>

        @endif

    </div>
</div>
@endsection
