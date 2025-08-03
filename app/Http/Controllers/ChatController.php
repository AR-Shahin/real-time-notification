<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Events\MessageSent;
use App\Models\GroupMessage;
use Illuminate\Http\Request;
use App\Events\GroupMessageSent;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    /**
     * Show the admin chat page
     */
 public function adminChat()
    {
        $messages = Message::orderBy('created_at')->get();
        return view('admin-chat', compact('messages'));
    }

    public function userChat()
    {
        $messages = Message::orderBy('created_at')->get();
        return view('user-chat', compact('messages'));
    }

    // API to store message from socket server
    public function storeMessage(Request $request)
    {
        $request->validate([
            'sender_type' => 'required|in:admin,user',
            'message' => 'required|string',
        ]);

        $message = Message::create($request->only('sender_type', 'message'));
        return response()->json($message);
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

        Http::post('http://localhost:3000/broadcast', [
            'event' => 'message-sent',
            'data' => [
                'sender_type' => 'admin',
                'message' => $message->message,
                'formatted_time' => $message->created_at->diffForHumans(),
            ]
        ]);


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
        Http::post('http://localhost:3000/broadcast', [
            'event' => 'message-sent',
            'data' => [
                'sender_type' => 'admin',
                'message' => $message->message,
                'formatted_time' => $message->created_at->diffForHumans(),
            ]
        ]);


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

    /**
     * Show the group chat page
     */
    public function groupChat()
    {
        $messages = GroupMessage::orderBy('created_at', 'asc')->get();
        return view('group-chat', compact('messages'));
    }

    /**
     * Send message in group chat
     */
    public function sendGroupMessage(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'message' => 'required|string|max:1000',
        ]);

        $message = GroupMessage::create([
            'username' => $request->username,
            'message' => $request->message,
        ]);

        // Broadcast the message
        event(new GroupMessageSent($message));

        return response()->json([
            'success' => true,
            'message' => $message,
            'formatted_time' => $message->created_at->format('H:i')
        ]);
    }

    /**
     * Get all group messages (API endpoint)
     */
    public function getGroupMessages()
    {
        $messages = GroupMessage::orderBy('created_at', 'asc')->get();
        return response()->json($messages);
    }

    public function storeFromSocket(Request $request)
    {
        $request->validate([
            'from_id' => 'required|integer',
            'to_id' => 'required|integer',
            'sender_type' => 'required|string|in:admin,user',
            'message' => 'required|string',
        ]);

        Message::create(
            [
            'sender_type' => $request->sender_type,
            'message' => $request->message,
            'from_id' => $request->from_id,
            'to_id' => $request->to_id,
            ]
        );

        return response()->json(['status' => 'ok']);
    }
}
