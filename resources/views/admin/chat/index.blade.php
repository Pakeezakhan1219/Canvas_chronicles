
@extends('layouts.admin')

@section('title', 'Customer Messages')
@section('page-heading', 'Customer Messages')

@section('content')
<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-[#292522]">Messages Inbox</h2>
            <p class="text-sm text-gray-500 mt-1">
                View, manage and delete customer conversations.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-gray-500">
            <span class="w-2 h-2 rounded-full bg-green-500"></span>
            {{ $conversations->total() }} total conversations
        </div>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error message --}}
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Inbox --}}
    <div class="bg-white rounded-2xl border border-[#EEE5D7] shadow-sm overflow-hidden">

        <div class="px-5 sm:px-6 py-5 border-b border-[#EEE5D7] flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-[#292522]">All Conversations</h3>
                <p class="text-xs text-gray-500 mt-1">Your customer support inbox</p>
            </div>

            <div class="w-10 h-10 rounded-xl bg-[#F8F4EC] flex items-center justify-center text-[#45513D]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                          d="M8 10h8M8 14h5m-9 6 1.5-4.5A8 8 0 1 1 20 16.5L4 20Z"/>
                </svg>
            </div>
        </div>

        @forelse($conversations as $conversation)

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-5 sm:px-6 py-5 border-b border-[#F1ECE3] last:border-b-0 hover:bg-[#FBF9F5] transition">

                {{-- Clickable conversation details --}}
                <a href="{{ route('admin.chat.show', $conversation->id) }}"
                   class="group flex items-center gap-4 min-w-0 flex-1">

                    {{-- Customer Avatar --}}
                    <div class="w-12 h-12 sm:w-14 sm:h-14 flex-shrink-0 rounded-full bg-[#EEE5D7] flex items-center justify-center text-[#45513D] font-semibold text-lg">
                        {{ strtoupper(substr($conversation->user?->name ?? $conversation->guest_name ?? 'G', 0, 1)) }}
                    </div>

                    {{-- Customer Details --}}
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center flex-wrap gap-2">
                            <h4 class="font-semibold text-[#292522] group-hover:text-[#45513D] transition truncate">
                                {{ $conversation->user?->name ?? $conversation->guest_name ?? 'Guest Customer' }}
                            </h4>

                            @if($conversation->status === 'open')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wide bg-green-50 text-green-700">
                                    Open
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wide bg-gray-100 text-gray-600">
                                    Closed
                                </span>
                            @endif
                        </div>

                        <p class="text-xs text-gray-400 mt-1 truncate">
                            {{ $conversation->user?->email ?? $conversation->guest_email ?? 'Guest visitor' }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2 truncate">
                            {{ $conversation->messages()->latest()->value('message') ?? 'No messages yet' }}
                        </p>
                    </div>
                </a>

                {{-- Time, Open and Delete --}}
                <div class="flex items-center justify-between sm:justify-end gap-3 pl-16 sm:pl-0 flex-shrink-0">

                    <span class="text-xs text-gray-400 whitespace-nowrap">
                        {{ $conversation->last_message_at
                            ? $conversation->last_message_at->timezone('Asia/Karachi')->format('d M, h:i A')
                            : 'New conversation' }}
                    </span>

                    {{-- Open Conversation --}}
                    <a href="{{ route('admin.chat.show', $conversation->id) }}"
                       title="Open conversation"
                       class="w-9 h-9 rounded-full bg-[#F8F4EC] text-[#80613B] flex items-center justify-center hover:bg-[#45513D] hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>

                    {{-- Delete Conversation --}}
                    <form action="{{ route('admin.chat.destroy', $conversation->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to permanently delete this conversation and all its messages? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="Delete conversation"
                                class="w-9 h-9 rounded-full bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5m4-5v5"/>
                            </svg>
                        </button>
                    </form>

                </div>
            </div>

        @empty

            <div class="text-center py-20 px-5">
                <div class="w-16 h-16 rounded-2xl bg-[#F8F4EC] flex items-center justify-center mx-auto mb-5 text-[#45513D]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M8 10h8M8 14h5m-9 6 1.5-4.5A8 8 0 1 1 20 16.5L4 20Z"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-[#292522]">No conversations yet</h3>
                <p class="text-sm text-gray-500 mt-2">
                    Customer messages will appear here when someone contacts your store.
                </p>
            </div>

        @endforelse

        {{-- Pagination --}}
        @if($conversations->hasPages())
            <div class="px-5 sm:px-6 py-5 border-t border-[#EEE5D7]">
                {{ $conversations->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
