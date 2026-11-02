<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ChatMessage;


class AdminChatController extends Controller
{
    // Display all customer conversations
    public function index()
    {
        $conversations = ChatConversation::with(['user'])
            ->withMax('messages', 'created_at')
            ->orderByDesc('last_message_at')
            ->paginate(15);

        return view('admin.chat.index', compact('conversations'));
    }

    // Display an individual conversation
    public function show(int $id)
    {
        $conversation = ChatConversation::with([
            'user',
            'messages' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }
        ])->findOrFail($id);

        // Mark customer messages as read by admin
        $conversation->messages()
            ->where('sender_type', 'customer')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->update([
            'last_read_by_admin_at' => now(),
        ]);

        return view('admin.chat.show', compact('conversation'));
    }

    // Send admin reply
    public function reply(Request $request, int $id)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:3000',
        ]);

        $conversation = ChatConversation::findOrFail($id);

        if ($conversation->status === 'closed') {
            return back()->with('error', 'This conversation is closed.');
        }

        $conversation->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return back()->with('success', 'Reply sent successfully!');
    }

    // Close a conversation
    public function close(int $id)
    {
        $conversation = ChatConversation::findOrFail($id);

        $conversation->update([
            'status' => 'closed',
        ]);

        return back()->with('success', 'Conversation closed successfully.');
    }

    // Reopen a conversation
    public function reopen(int $id)
    {
        $conversation = ChatConversation::findOrFail($id);

        $conversation->update([
            'status' => 'open',
        ]);

        return back()->with('success', 'Conversation reopened successfully.');
    }
    public function messages(int $id)
    {
        $conversation = ChatConversation::with('user')->findOrFail($id);

        // Mark customer messages as read by admin.
        $conversation->messages()
            ->where('sender_type', 'customer')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->orderBy('id')
            ->get()
            ->map(function ($message) use ($conversation) {
                return [
                    'id' => $message->id,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $message->sender_type === 'admin'
                        ? 'You'
                        : ($conversation->user?->name ?? $conversation->guest_name ?? 'Customer'),
                    'message' => $message->message,
                    'time' => $message->created_at
                        ->timezone('Asia/Karachi')
                        ->format('d M, h:i A'),
                ];
            });

        return response()->json([
            'messages' => $messages,
        ]);
    }
    // Delete a conversation and all its messages
    public function destroy(int $id)
    {
        $conversation = ChatConversation::findOrFail($id);

        DB::transaction(function () use ($conversation) {
            $conversation->messages()->delete();
            $conversation->delete();
        });

        return redirect()
            ->route('admin.chat.index')
            ->with('success', 'Conversation deleted successfully.');
    }
   public function destroyMessage(int $conversationId, int $messageId)
{
    $conversation = ChatConversation::findOrFail($conversationId);

    $message = ChatMessage::where('conversation_id', $conversation->id)
        ->where('id', $messageId)
        ->where('sender_type', 'admin')
        ->firstOrFail();

    $message->delete();

    return redirect()
        ->route('admin.chat.show', $conversationId)
        ->with('success', 'Message deleted successfully.');
}
}
