<?php

use App\Events\TestEvent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

// Original welcome page
Route::get('/', function () {
    return view('welcome');
});

// Chat routes
Route::get('/admin-chat', [ChatController::class, 'adminChat']);
Route::get('/user-chat', [ChatController::class, 'userChat']);
Route::post('/send-admin-message', [ChatController::class, 'sendAdminMessage']);
Route::post('/send-user-message', [ChatController::class, 'sendUserMessage']);
Route::get('/messages', [ChatController::class, 'getMessages']);

// Group chat routes
Route::get('/group-chat', [ChatController::class, 'groupChat']);
Route::post('/send-group-message', [ChatController::class, 'sendGroupMessage']);
Route::get('/group-messages', [ChatController::class, 'getGroupMessages']);

// Original test route (keeping for backwards compatibility)
Route::get('/admin',function () {
    try {
        $message = 'Hello World from Admin Route at ' . now()->format('H:i:s');
        //event(new TestEvent($message));
        Http::post('http://localhost:3000/broadcast', [
            'event' => 'message',
            'data' => [
                'text' => 'Custom admin package!',
                'from' => 'admin'
            ]
        ]);
        Http::post('http://localhost:3000/broadcast', [
            'event' => 'custom-event',
            'data' => [
                'text' => 'Custom event package!',
                'from' => 'admin'
            ]
        ]);

        return response()->json([
            'message' => 'Event broadcasted successfully!',
            'status' => 'success',
            'broadcast_message' => $message,
            'time' => now()->toDateTimeString()
        ]);
    } catch (Exception $e) {
        return response()->json([
            'message' => 'Error broadcasting event',
            'status' => 'error',
            'error' => $e->getMessage()
        ], 500);
    }
});


Route::view("custom-socket",'custom-socket');
