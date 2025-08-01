<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Show the admin chat page
     */
    public function adminChat()
    {
        $messages = Message::orderBy('created_at', 'asc')->get();
        return view('admin-chat', compact('messages'));
    }

    /**
     * Show the user chat page
     */
    public function userChat()
    {
        $messages = Message::orderBy('created_at', 'asc')->get();
        return view('user-chat', compact('messages'));
    }

    /**
     * Send message from admin
     */
    public function sendAdminMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'sender_type' => 'admin',
            'message' => $request->message,
        ]);

        // Broadcast the message
        event(new MessageSent($message));

        return response()->json([
            'success' => true,
            'message' => $message,
            'formatted_time' => $message->created_at->format('H:i')
        ]);
    }

    /**
     * Send message from user
     */
    public function sendUserMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'sender_type' => 'user',
            'message' => $request->message,
        ]);

        // Broadcast the message
        event(new MessageSent($message));

        return response()->json([
            'success' => true,
            'message' => $message,
            'formatted_time' => $message->created_at->format('H:i')
        ]);
    }

    /**
     * Get all messages (API endpoint)
     */
    public function getMessages()
    {
        $messages = Message::orderBy('created_at', 'asc')->get();
        return response()->json($messages);
    }
}
