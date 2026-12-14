@extends('layouts.store')

@section('title', 'Chat with Us | Canvas Chronicles')

@section('content')

    <style>
        .chat-messages {
            scrollbar-width: thin;
            scrollbar-color: #c9bea9 transparent;
        }

        .chat-message {
            max-width: 75%;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        @media (max-width: 640px) {
            .chat-message {
                max-width: 88%;
            }
        }
    </style>

    <div class="max-w-5xl mx-auto px-3 sm:px-5 py-6 sm:py-10">

        <section class="bg-white rounded-2xl shadow-lg border border-[#E8E0D3] overflow-hidden flex flex-col"
            style="height: min(720px, 75vh); min-height: 480px;">

            {{-- Chat heading --}}
            <div class="px-4 sm:px-6 py-4 border-b border-[#EEE5D7] flex items-center gap-3 shrink-0">

                <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0 bg-[#EEE5D7]">
                    <img src="{{ asset('images/logo.png') }}" alt="Canvas Chronicles Logo"
                        class="w-full h-full object-contain p-1">
                </div>

                <div class="min-w-0">
                    <h2 class="font-semibold text-[#292522] text-base sm:text-lg">
                        Chat with Canvas Chronicles
                    </h2>

                    <p class="text-xs sm:text-sm text-[#78816F]">
                        Send us a message. We'll reply as soon as possible.
                    </p>
                </div>

                <div class="ml-auto hidden sm:flex items-center gap-2 text-xs text-[#78816F]">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Customer Support
                </div>

            </div>

            {{-- Messages --}}
            <div id="messages" class="chat-messages flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 bg-[#FBF9F5]">

                <div id="loading" class="text-center text-sm text-gray-400 py-8">
                    Loading your conversation...
                </div>

            </div>

            {{-- Right-click context menu --}}
            <div id="messageContextMenu"
                class="hidden fixed z-50 w-48 bg-white rounded-xl shadow-xl border border-[#EEE5D7] py-2">

                <button type="button" id="deleteMessageOption"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5m4-5v5" />
                    </svg>

                    Delete Message
                </button>
            </div>

            {{-- Message input --}}
            <form id="chat-form" class="p-3 sm:p-4 border-t border-[#EEE5D7] bg-white shrink-0">

                <div class="flex items-end gap-2">

                    <textarea id="message-input" rows="1" maxlength="3000" placeholder="Write your message..."
                        class="flex-1 resize-none rounded-xl border border-[#DDD3C2] bg-[#FBF9F5] px-4 py-3 text-sm text-[#292522] outline-none focus:border-[#45513D] focus:ring-1 focus:ring-[#45513D]"
                        required></textarea>

                    <button id="send-button" type="submit"
                        class="bg-[#45513D] hover:bg-[#35402F] text-white px-5 py-3 rounded-xl font-semibold text-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Send
                    </button>

                </div>

                <p id="chat-error" class="text-red-600 text-xs mt-2 hidden"></p>

                <p class="text-center text-[11px] text-gray-400 mt-3">
                    Your messages are saved securely in our chat system.
                </p>

            </form>

        </section>

        <p class="text-center text-xs text-[#8A8174] mt-4">
            Canvas Chronicles · A conversation about art
        </p>

    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const messagesContainer = document.getElementById('messages');
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const sendButton = document.getElementById('send-button');
            const errorBox = document.getElementById('chat-error');

            const contextMenu = document.getElementById('messageContextMenu');
            const deleteOption = document.getElementById('deleteMessageOption');

            const messagesUrl = @json(route('chat.messages', [], false));
            const sendUrl = @json(route('chat.send', [], false));

            const deleteUrlTemplate = @json(route('chat.messages.destroy', ['messageId' => '__MESSAGE_ID__'], false));
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            let displayedMessageIds = new Set();
            let isLoadingMessages = false;
            let isSendingMessage = false;
            let firstLoad = true;
            let selectedMessageId = null;

            // Display an individual message.
            function displayMessage(message) {

                const isCustomer = message.sender_type === 'customer';

                const wrapper = document.createElement('div');

                wrapper.dataset.messageId = message.id;
                wrapper.dataset.senderType = message.sender_type;

                wrapper.className = isCustomer ?
                    'flex justify-end' :
                    'flex justify-start';

                const bubble = document.createElement('div');

                bubble.className = isCustomer ?
                    'chat-message bg-[#45513D] text-white rounded-2xl rounded-br-sm px-4 py-3 shadow-sm' :
                    'chat-message bg-[#EEE5D7] text-[#292522] rounded-2xl rounded-bl-sm px-4 py-3 shadow-sm';

                const text = document.createElement('p');

                text.className = 'text-sm leading-relaxed';
                text.textContent = message.message;

                const time = document.createElement('p');

                time.className = isCustomer ?
                    'text-[10px] text-[#D8E0D2] text-right mt-2' :
                    'text-[10px] text-gray-500 text-right mt-2';

                time.textContent = message.created_at;

                bubble.appendChild(text);
                bubble.appendChild(time);

                wrapper.appendChild(bubble);
                messagesContainer.appendChild(wrapper);
            }

            // Load the complete conversation and check for new messages.
            async function loadMessages() {

                if (isLoadingMessages || document.hidden) {
                    return;
                }

                isLoadingMessages = true;

                try {

                    const wasAtBottom =
                        messagesContainer.scrollHeight -
                        messagesContainer.scrollTop -
                        messagesContainer.clientHeight < 100;

                    const response = await fetch(messagesUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Could not load messages.');
                    }

                    const messages = await response.json();

                    if (!Array.isArray(messages)) {
                        throw new Error('Invalid messages response.');
                    }

                    // First load: display all previous messages.
                    if (firstLoad) {

                        messagesContainer.innerHTML = '';

                        displayedMessageIds.clear();

                        if (messages.length === 0) {

                            const emptyMessage = document.createElement('div');

                            emptyMessage.id = 'empty-message';

                            emptyMessage.className =
                                'text-center text-sm text-gray-400 py-10';

                            emptyMessage.textContent =
                                'Welcome! Send us a message to start a conversation.';

                            messagesContainer.appendChild(emptyMessage);

                        } else {

                            messages.forEach(message => {

                                displayMessage(message);

                                displayedMessageIds.add(String(message.id));

                            });

                        }

                        firstLoad = false;

                        messagesContainer.scrollTop =
                            messagesContainer.scrollHeight;

                        return;
                    }

                    // Later refreshes: display only new messages.
                    let addedNewMessage = false;

                    messages.forEach(message => {

                        const messageId = String(message.id);

                        if (displayedMessageIds.has(messageId)) {
                            return;
                        }

                        document.getElementById('empty-message')?.remove();

                        displayMessage(message);

                        displayedMessageIds.add(messageId);

                        addedNewMessage = true;

                    });

                    // Scroll down only if the customer was already near the bottom.
                    if (addedNewMessage && wasAtBottom) {

                        messagesContainer.scrollTop =
                            messagesContainer.scrollHeight;

                    }

                } catch (error) {

                    console.error('Chat refresh error:', error);

                } finally {

                    isLoadingMessages = false;

                }
            }

            // Right-click only on the customer's own messages.
            messagesContainer.addEventListener('contextmenu', function(event) {

                const messageElement = event.target.closest('[data-message-id]');

                if (!messageElement ||
                    messageElement.dataset.senderType !== 'customer') {

                    contextMenu.classList.add('hidden');
                    selectedMessageId = null;
                    return;
                }

                event.preventDefault();

                selectedMessageId = messageElement.dataset.messageId;

                contextMenu.classList.remove('hidden');

                const menuWidth = 192;
                const menuHeight = 55;

                const left = Math.min(
                    event.clientX,
                    window.innerWidth - menuWidth - 10
                );

                const top = Math.min(
                    event.clientY,
                    window.innerHeight - menuHeight - 10
                );

                contextMenu.style.left = left + 'px';
                contextMenu.style.top = top + 'px';

            });

            // Hide context menu when clicking elsewhere.
            document.addEventListener('click', function(event) {

                if (!contextMenu.contains(event.target)) {
                    contextMenu.classList.add('hidden');
                }

            });

            // Hide context menu with Escape.
            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {
                    contextMenu.classList.add('hidden');
                }

            });

            // Delete selected customer message.
            deleteOption.addEventListener('click', function() {

                if (!selectedMessageId) {
                    return;
                }

                contextMenu.classList.add('hidden');

                if (!confirm('Are you sure you want to delete this message?')) {
                    return;
                }

                const form = document.createElement('form');

                form.method = 'POST';

                form.action = deleteUrlTemplate.replace(
                    '__MESSAGE_ID__',
                    encodeURIComponent(selectedMessageId)
                );

                const csrf = document.createElement('input');

                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = csrfToken;

                const method = document.createElement('input');

                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);

                document.body.appendChild(form);

                form.submit();

            });

            // Send a message.
            chatForm.addEventListener('submit', async function(event) {

                event.preventDefault();

                if (isSendingMessage) {
                    return;
                }

                const message = messageInput.value.trim();

                if (!message) {
                    return;
                }

                isSendingMessage = true;
                sendButton.disabled = true;

                errorBox.classList.add('hidden');

                try {

                    const response = await fetch(sendUrl, {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },

                        body: JSON.stringify({
                            message: message
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            result.message || 'Unable to send your message.'
                        );
                    }

                    messageInput.value = '';

                    await loadMessages();

                    messagesContainer.scrollTop =
                        messagesContainer.scrollHeight;

                } catch (error) {

                    errorBox.textContent = error.message;
                    errorBox.classList.remove('hidden');

                } finally {

                    isSendingMessage = false;
                    sendButton.disabled = false;
                    messageInput.focus();

                }

            });

            // Enter sends; Shift + Enter creates a new line.
            messageInput.addEventListener('keydown', function(event) {

                if (event.key === 'Enter' && !event.shiftKey) {

                    event.preventDefault();

                    chatForm.requestSubmit();

                }

            });

            // Initial load.
            loadMessages();

            // Automatically refresh every 3 seconds.
            setInterval(loadMessages, 3000);

        });
    </script>
@endpush
