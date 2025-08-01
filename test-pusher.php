<?php

require_once 'vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Test Pusher connection
try {
    $pusher = new \Pusher\Pusher(
        $_ENV['PUSHER_APP_KEY'],
        $_ENV['PUSHER_APP_SECRET'],
        $_ENV['PUSHER_APP_ID'],
        [
            'cluster' => $_ENV['PUSHER_APP_CLUSTER'],
            'useTLS' => true
        ]
    );

    // Send a test message
    $data = ['message' => 'Test message from PHP script'];
    $pusher->trigger('chat-channel', 'message-sent', $data);
    
    echo "✅ Test message sent successfully!\n";
    echo "Message: " . $data['message'] . "\n";
    echo "Channel: chat-channel\n";
    echo "Event: message-sent\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
