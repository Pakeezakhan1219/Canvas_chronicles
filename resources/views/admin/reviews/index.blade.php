@extends('layouts.admin')

@section('title', 'Manage Reviews')
@section('page-heading', 'Manage Reviews')

@section('content')
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h2 class="text-xl font-semibold text-[#292522]">Customer Reviews</h2>
            <p class="text-sm text-gray-500 mt-1">
                Review customer feedback and manage its visibility on your website.
            </p>
        </div>

        {{-- Status Filter --}}
        <div class="bg-white border border-[#EEE5D7] rounded-xl p-5">
            <form method="GET" action="{{ route('admin.reviews.index') }}"
                class="flex flex-col sm:flex-row gap-4 sm:items-end">

                <div class="flex-1">
                    <label for="status" class="block text-sm font-medium text-[#292522] mb-2">
                        Filter by Status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-lg border border-[#EEE5D7] px-4 py-3 text-sm focus:border-[#45513D] focus:ring-[#45513D]">

                        <option value="">All Reviews</option>
                        <option value="pending" @selected(request('status') === 'pending')>
                            Pending
                        </option>
                        <option value="approved" @selected(request('status') === 'approved')>
                            Approved
                        </option>
                        <option value="rejected" @selected(request('status') === 'rejected')>
                            Rejected
                        </option>

                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="px-5 py-3 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2F] transition">
                        Apply Filter
                    </button>

                    <a href="{{ route('admin.reviews.index') }}"
                        class="px-5 py-3 rounded-lg border border-[#EEE5D7] text-[#45513D] text-sm font-medium hover:bg-[#F8F4EC] transition">
                        Clear
                    </a>
                </div>

            </form>
        </div>

        {{-- Reviews Table --}}
        <div class="bg-white border border-[#EEE5D7] rounded-xl overflow-hidden">

            <div class="p-5 sm:p-6 border-b border-[#EEE5D7]">
                <h3 class="text-lg font-semibold text-[#292522]">All Reviews</h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $reviews->total() }} review(s) found.
                </p>
            </div>

            @if ($reviews->count())

                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'approved' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                    ];
                @endphp

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Customer</th>
                                <th class="px-5 py-4 font-semibold">Painting</th>
                                <th class="px-5 py-4 font-semibold">Rating</th>
                                <th class="px-5 py-4 font-semibold">Review</th>
                                <th class="px-5 py-4 font-semibold">Date</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EEE5D7]">

                            @foreach ($reviews as $review)
                                <tr class="hover:bg-[#F8F4EC]/60 transition">

                                    {{-- Customer --}}
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-[#292522] whitespace-nowrap">
                                            {{ $review->user?->name ?? ($review->guest_name ?? 'Guest') }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $review->email ?? ($review->user?->email ?? '—') }}
                                        </p>
                                    </td>

                                    {{-- Painting --}}
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-medium text-[#292522] whitespace-nowrap">
                                            {{ $review->painting?->title ?? 'Painting unavailable' }}
                                        </p>
                                    </td>

                                    {{-- Rating --}}
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="text-[#B18A50] font-semibold">
                                            {{ str_repeat('★', max(0, min(5, (int) $review->rating))) }}{{ str_repeat('☆', 5 - max(0, min(5, (int) $review->rating))) }}
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            ({{ $review->rating }}/5)
                                        </span>
                                    </td>

                                    {{-- Review Comment --}}
                                    <td class="px-5 py-4 min-w-[220px] max-w-xs">
                                        <p class="text-sm text-gray-600 line-clamp-3">
                                            {{ $review->comment }}
                                        </p>
                                    </td>

                                    @if ($review->admin_reply)
                                        <div class="mt-3 p-3 bg-[#F8F4EC] rounded-lg border-l-2 border-[#B18A50]">
                                            <p class="text-xs font-semibold text-[#45513D]">
                                                Your Reply
                                            </p>

                                            <p class="text-xs text-gray-600 mt-1">
                                                {{ $review->admin_reply }}
                                            </p>

                                            @if ($review->admin_replied_at)
                                                <p class="text-[10px] text-gray-400 mt-2">
                                                    {{ $review->admin_replied_at->format('d M Y, h:i A') }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif
                                    {{-- Date --}}
                                    <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                        {{ $review->created_at->format('d M Y') }}
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $statusColors[$review->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($review->status) }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-5 py-4">
                                        <div class="flex flex-col gap-2 min-w-[130px]">

                                            {{-- Update Status --}}
                                            <form action="{{ route('admin.reviews.update', $review) }}" method="POST"
                                                class="flex gap-2">

                                                @csrf
                                                @method('PATCH')

                                                <select name="status" aria-label="Review status"
                                                    class="min-w-0 flex-1 rounded-lg border border-[#EEE5D7] px-2 py-2 text-xs focus:border-[#45513D] focus:ring-[#45513D]">

                                                    <option value="pending" @selected($review->status === 'pending')>
                                                        Pending
                                                    </option>

                                                    <option value="approved" @selected($review->status === 'approved')>
                                                        Approved
                                                    </option>

                                                    <option value="rejected" @selected($review->status === 'rejected')>
                                                        Rejected
                                                    </option>

                                                </select>

                                                <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-[#45513D] text-white text-xs hover:bg-[#343E2F] transition">
                                                    Save
                                                </button>
                                            </form>
                                            {{-- Admin Reply --}}
                                            <form action="{{ route('admin.reviews.reply', $review) }}" method="POST"
                                                class="space-y-2 border-t border-[#EEE5D7] pt-3">

                                                @csrf

                                                <label class="block text-xs font-semibold text-[#45513D]">
                                                    {{ $review->admin_reply ? 'Edit Your Reply' : 'Reply to Customer' }}
                                                </label>

                                                <textarea name="admin_reply" rows="3" maxlength="5000" required placeholder="Write your response..."
                                                    class="w-full rounded-lg border border-[#EEE5D7] px-3 py-2 text-xs focus:border-[#45513D] focus:ring-[#45513D]">{{ old('admin_reply', $review->admin_reply) }}</textarea>

                                                <button type="submit"
                                                    class="w-full px-3 py-2 rounded-lg bg-[#B18A50] text-white text-xs hover:bg-[#80613B] transition">
                                                    {{ $review->admin_reply ? 'Update Reply' : 'Send Reply' }}
                                                </button>

                                                @if ($review->admin_reply)
                                                    <p class="text-[11px] text-green-700">
                                                        <i data-lucide="check-circle" class="inline w-3 h-3"></i>
                                                        Reply published
                                                    </p>
                                                @endif

                                            </form>
                                            {{-- Delete --}}
                                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this review?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="w-full px-3 py-2 rounded-lg border border-red-200 text-red-600 text-xs hover:bg-red-50 transition">
                                                    Delete Review
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-5 border-t border-[#EEE5D7]">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="text-center py-16 px-6">
                    <div class="text-4xl mb-4">⭐</div>

                    <h3 class="text-lg font-semibold text-[#292522]">
                        No reviews found
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        No reviews match the selected filter.
                    </p>
                </div>

            @endif

        </div>

    </div>
@endsection
