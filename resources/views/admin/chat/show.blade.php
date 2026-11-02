
@extends('layouts.admin')

@section('title', 'Customer Conversation')
@section('page-heading', 'Customer Messages')

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    {{-- Back button and status --}}
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('admin.chat.index') }}"
           class="text-sm font-medium text-[#80613B] hover:text-[#45513D]">
            ← Back to inbox
        </a>

        @if($conversation->status === 'open')
            <span class="px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                Open conversation
            </span>
        @else
            <span class="px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                Closed conversation
            </span>
        @endif
    </div>

    {{-- Chat container --}}
    <div class="bg-white rounded-2xl border border-[#EEE5D7] shadow-sm overflow-hidden flex flex-col"
         style="height: calc(100vh - 230px); min-height: 500px;">

        {{-- Customer header --}}
        <div class="px-4 sm:px-6 py-4 border-b border-[#EEE5D7] flex items-center justify-between gap-3">

            <div class="flex items-center gap-3 min-w-0">
                <div class="w-12 h-12 flex-shrink-0 rounded-full bg-[#EEE5D7] text-[#45513D] flex items-center justify-center font-semibold text-lg">
                    {{ strtoupper(substr($conversation->user?->name ?? $conversation->guest_name ?? 'G', 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <h2 class="font-semibold text-[#292522] truncate">
                        {{ $conversation->user?->name ?? $conversation->guest_name ?? 'Guest Customer' }}
                    </h2>

                    <p class="text-xs text-gray-500 truncate mt-1">
                        {{ $conversation->user?->email ?? $conversation->guest_email ?? 'Guest visitor' }}
                    </p>
                </div>
            </div>

            @if($conversation->status === 'open')
                <form action="{{ route('admin.chat.close', $conversation->id) }}"
                      method="POST"
                      onsubmit="return confirm('Close this conversation?')">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold">
                        Close Chat
                    </button>
                </form>
            @else
                <form action="{{ route('admin.chat.reopen', $conversation->id) }}"
                      method="POST">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 text-xs font-semibold">
                        Reopen Chat
                    </button>
                </form>
            @endif
        </div>

        {{-- Messages --}}
        <div id="messages"
             data-url="{{ route('admin.chat.messages', $conversation->id) }}"
             data-delete-url="{{ route('admin.chat.messages.destroy', [$conversation->id, '__MESSAGE_ID__']) }}"
             class="flex-1 overflow-y-auto px-4 sm:px-7 py-6 space-y-5 bg-[#F8F6F1]"
             style="scrollbar-width: thin;">

            @forelse($conversation->messages as $message)
                <div data-message-id="{{ $message->id }}"
                     data-sender-type="{{ $message->sender_type }}"
                     class="flex {{ $message->sender_type === 'admin' ? 'justify-end' : 'justify-start' }}">

                    <div class="max-w-[85%] sm:max-w-[72%]">

                        <p class="text-[10px] text-gray-400 mb-1 {{ $message->sender_type === 'admin' ? 'text-right mr-1' : 'ml-1' }}">
                            {{ $message->sender_type === 'admin'
                                ? 'You'
                                : ($conversation->user?->name ?? $conversation->guest_name ?? 'Customer') }}
                        </p>

                        <div class="px-4 py-3 shadow-sm
                            {{ $message->sender_type === 'admin'
                                ? 'bg-[#45513D] text-white rounded-2xl rounded-br-sm'
                                : 'bg-white text-[#292522] border border-[#EEE5D7] rounded-2xl rounded-bl-sm' }}">

                            <p class="text-sm leading-relaxed whitespace-pre-wrap break-words">{{ $message->message }}</p>

                            <div class="flex items-center justify-end gap-1.5 mt-2">
                                <span class="text-[10px] {{ $message->sender_type === 'admin' ? 'text-[#D8E0D2]' : 'text-gray-400' }}">
                                    {{ $message->created_at->timezone('Asia/Karachi')->format('d M, h:i A') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div id="emptyMessages"
                     class="h-full flex flex-col items-center justify-center text-center">
                    <p class="font-medium text-[#292522]">No messages yet</p>
                    <p class="text-xs text-gray-500 mt-1">Messages will appear here.</p>
                </div>
            @endforelse

        </div>

        {{-- Right-click menu --}}
        <div id="messageContextMenu"
             class="hidden fixed z-50 w-48 bg-white rounded-xl shadow-xl border border-[#EEE5D7] py-2">

            <button type="button"
                    id="deleteMessageOption"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition">

                <svg class="w-4 h-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5m4-5v5"/>
                </svg>

                Delete Message
            </button>
        </div>

        {{-- Reply form --}}
        @if($conversation->status === 'open')
            <form id="replyForm"
                  action="{{ route('admin.chat.reply', $conversation->id) }}"
                  method="POST"
                  class="p-3 sm:p-5 border-t border-[#EEE5D7] bg-white">

                @csrf

                <div class="flex items-end gap-2 sm:gap-3">
                    <div class="flex-1 min-w-0">
                        <textarea id="replyMessage"
                                  name="message"
                                  rows="1"
                                  maxlength="3000"
                                  placeholder="Write your message..."
                                  required
                                  class="w-full resize-none rounded-xl border border-[#DDD3C2] bg-[#FBF9F5] px-4 py-3 text-sm text-[#292522] outline-none focus:border-[#45513D] focus:ring-1 focus:ring-[#45513D]">{{ old('message') }}</textarea>
                    </div>

                    <button id="sendMessageButton"
                            type="submit"
                            class="flex-shrink-0 px-4 sm:px-5 py-3 rounded-xl bg-[#45513D] text-white text-sm font-semibold hover:bg-[#35402F] disabled:opacity-50 disabled:cursor-not-allowed">
                        Send
                    </button>
                </div>

                @error('message')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

                <p class="text-[10px] text-gray-400 mt-2 hidden sm:block">
                    Press Enter to send · Shift + Enter for a new line
                </p>
            </form>
        @else
            <div class="p-4 bg-[#F8F4EC] border-t border-[#EEE5D7] text-center">
                <p class="text-sm text-gray-600">
                    This conversation is closed. Reopen it to send another message.
                </p>
            </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const messagesArea = document.getElementById('messages');
    const replyForm = document.getElementById('replyForm');
    const replyBox = document.getElementById('replyMessage');
    const sendButton = document.getElementById('sendMessageButton');
    const contextMenu = document.getElementById('messageContextMenu');
    const deleteOption = document.getElementById('deleteMessageOption');

    if (!messagesArea) return;

    // Prevent duplicate form submissions
    let isSending = false;

    if (replyForm) {
        replyForm.addEventListener('submit', function (event) {

            if (isSending) {
                event.preventDefault();
                return;
            }

            if (!replyBox.value.trim()) {
                event.preventDefault();
                return;
            }

            isSending = true;
            sendButton.disabled = true;
            sendButton.textContent = 'Sending...';
        });
    }

    messagesArea.scrollTop = messagesArea.scrollHeight;

    // Right-click menu for admin messages only
    messagesArea.addEventListener('contextmenu', function (event) {

        const messageElement = event.target.closest('[data-message-id]');

        if (!messageElement ||
            messageElement.dataset.senderType !== 'admin') {
            contextMenu.classList.add('hidden');
            return;
        }

        event.preventDefault();

        selectedMessageId = messageElement.dataset.messageId;

        contextMenu.classList.remove('hidden');

        const menuWidth = 192;
        const menuHeight = 55;

        const left = Math.min(event.clientX, window.innerWidth - menuWidth - 10);
        const top = Math.min(event.clientY, window.innerHeight - menuHeight - 10);

        contextMenu.style.left = left + 'px';
        contextMenu.style.top = top + 'px';
    });

    let selectedMessageId = null;

    document.addEventListener('click', function (event) {
        if (!contextMenu.contains(event.target)) {
            contextMenu.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            contextMenu.classList.add('hidden');
        }
    });

    // Delete message
    deleteOption.addEventListener('click', function () {

        if (!selectedMessageId) return;

        contextMenu.classList.add('hidden');

        if (!confirm('Are you sure you want to delete this message?')) {
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';

        form.action = messagesArea.dataset.deleteUrl.replace(
            '__MESSAGE_ID__',
            selectedMessageId
        );

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        form.append(csrf, method);
        document.body.appendChild(form);
        form.submit();
    });

    // Enter sends; Shift + Enter creates a new line
    if (replyBox) {
        replyBox.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();

                if (this.value.trim() !== '' && !isSending) {
                    replyForm.requestSubmit();
                }
            }
        });

        replyBox.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
    }

    // Automatically refresh messages without submitting them
    async function refreshMessages() {

        try {
            const response = await fetch(messagesArea.dataset.url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return;

            const data = await response.json();

            const wasAtBottom =
                messagesArea.scrollHeight - messagesArea.scrollTop
                <= messagesArea.clientHeight + 100;

            const existingIds = new Set(
                Array.from(messagesArea.querySelectorAll('[data-message-id]'))
                    .map(element => element.dataset.messageId)
            );

            let addedNewMessage = false;

            data.messages.forEach(message => {

                if (existingIds.has(String(message.id))) return;

                const emptyState = document.getElementById('emptyMessages');
                if (emptyState) emptyState.remove();

                const isAdmin = message.sender_type === 'admin';

                const wrapper = document.createElement('div');
                wrapper.dataset.messageId = message.id;
                wrapper.dataset.senderType = message.sender_type;
                wrapper.className = `flex ${isAdmin ? 'justify-end' : 'justify-start'}`;

                const content = document.createElement('div');
                content.className = 'max-w-[85%] sm:max-w-[72%]';

                const sender = document.createElement('p');
                sender.className = `text-[10px] text-gray-400 mb-1 ${isAdmin ? 'text-right mr-1' : 'ml-1'}`;
                sender.textContent = message.sender_name;

                const bubble = document.createElement('div');
                bubble.className = isAdmin
                    ? 'px-4 py-3 shadow-sm bg-[#45513D] text-white rounded-2xl rounded-br-sm'
                    : 'px-4 py-3 shadow-sm bg-white text-[#292522] border border-[#EEE5D7] rounded-2xl rounded-bl-sm';

                const messageText = document.createElement('p');
                messageText.className = 'text-sm leading-relaxed whitespace-pre-wrap break-words';
                messageText.textContent = message.message;

                const footer = document.createElement('div');
                footer.className = 'flex items-center justify-end gap-1.5 mt-2';

                const time = document.createElement('span');
                time.className = isAdmin
                    ? 'text-[10px] text-[#D8E0D2]'
                    : 'text-[10px] text-gray-400';

                time.textContent = message.time;

                footer.appendChild(time);
                bubble.append(messageText, footer);
                content.append(sender, bubble);
                wrapper.appendChild(content);
                messagesArea.appendChild(wrapper);

                addedNewMessage = true;
            });

            if (addedNewMessage && wasAtBottom) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }

        } catch (error) {
            console.error('Could not refresh chat messages:', error);
        }
    }

    refreshMessages();
    setInterval(refreshMessages, 3000);

});
</script>
@endpush
