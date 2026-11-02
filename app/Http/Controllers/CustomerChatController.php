<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CustomerChatController extends Controller
{
    /**
     * Get or create the customer's conversation.
     */
    private function getConversation(Request $request): ChatConversation
    {
        // Logged-in customer: use their account ID.
        if (Auth::check()) {
            return ChatConversation::firstOrCreate(
                ['user_id' => Auth::id()],
                ['status' => 'open']
            );
        }

        // Guest customer: use a persistent browser cookie.
        $token = $request->cookie('chat_guest_token');

        if (!$token) {
            $token = (string) Str::uuid();

            // Save the guest token for one year.
            Cookie::queue(cookie(
                'chat_guest_token',
                $token,
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax'
            ));
        }

        return ChatConversation::firstOrCreate(
            ['guest_token' => $token],
            ['status' => 'open']
        );
    }

    /**
     * Display the chat page.
     */
    public function index(Request $request)
    {
        $conversation = $this->getConversation($request);

        return view('chat.index', compact('conversation'));
    }

    /**
     * Load previous messages.
     */
    public function messages(Request $request)
    {
        $conversation = $this->getConversation($request);

        // Mark admin messages as read by customer.
        $conversation->messages()
            ->where('sender_type', 'admin')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->update([
            'last_read_by_customer_at' => now(),
        ]);

        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'sender_type' => $message->sender_type,
                    'message' => $message->message,
                    'created_at' => $message->created_at
                        ->timezone('Asia/Karachi')
                        ->format('h:i A'),
                ];
            });

        return response()->json($messages);
    }

    /**
     * Send a customer message.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:3000',
        ]);

        $conversation = $this->getConversation($request);

        if ($conversation->status === 'closed') {
            return response()->json([
                'message' => 'This conversation is closed.',
            ], 403);
        }

        $conversation->messages()->create([
            'sender_type' => 'customer',
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully.',
        ]);
    }

    /**
     * Delete a customer's own message.
     */
    public function destroyMessage(Request $request, int $messageId)
    {
        $conversation = $this->getConversation($request);

        // Only find customer messages in this visitor's conversation.
        $message = ChatMessage::where('conversation_id', $conversation->id)
            ->where('id', $messageId)
            ->where('sender_type', 'customer')
            ->firstOrFail();

        // Logged-in customers can delete only messages sent by their account.
        if (Auth::check()) {
            abort_unless(
                (int) $message->sender_id === (int) Auth::id(),
                403
            );
        } else {
            // Guest ownership is established by the persistent guest cookie
            // used to retrieve this conversation.
            abort_unless(
                $conversation->guest_token === $request->cookie('chat_guest_token'),
                403
            );
        }

        $message->delete();

        return redirect()
            ->route('chat.index')
            ->with('success', 'Your message was deleted.');
    }
}
