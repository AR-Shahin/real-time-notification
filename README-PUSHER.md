# Laravel Pusher Real-time Messaging Setup

This Laravel application demonstrates real-time messaging using Pusher WebSockets.

## 🚀 Quick Start

### Start the Development Environment
```bash
./start-dev.sh
```

This will start both the Laravel server and queue worker.

### Manual Start (Alternative)
```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start queue worker
php artisan queue:work
```

## 📋 How to Test

### Main Dashboard
1. **Open the main page**: http://localhost:8000
2. **Choose a chat system** from the available options

### Admin-User Chat
1. **Admin Page**: http://localhost:8000/admin-chat
2. **User Page**: http://localhost:8000/user-chat
3. Send messages from either page and watch them appear in real-time on both

### Group Chat
1. **Group Chat**: http://localhost:8000/group-chat
2. Enter a username when prompted
3. Open multiple browser tabs/windows with different usernames
4. Chat with multiple users in real-time

### Test Broadcasting
1. **Trigger events**: Visit http://localhost:8000/admin
2. **Watch real-time updates**: Messages will appear instantly on the main page

## 🔧 Configuration

### Environment Variables
The following Pusher configuration is set in `.env`:

```env
BROADCAST_CONNECTION=pusher
QUEUE_CONNECTION=database

PUSHER_APP_ID=1228973
PUSHER_APP_KEY=b682226543644a340fdf
PUSHER_APP_SECRET=b8fc1664bb74d217e611
PUSHER_APP_CLUSTER=ap2
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
```

## 📁 Key Files

### Backend
- `app/Events/TestEvent.php` - The broadcastable event
- `app/Providers/BroadcastServiceProvider.php` - Broadcasting service provider
- `routes/web.php` - Routes for main page and admin trigger
- `bootstrap/providers.php` - Service provider registration

### Frontend
- `resources/views/welcome.blade.php` - Main page with Pusher client

## 🔄 How It Works

1. **Admin Route** (`/admin`): Triggers a `TestEvent` with a message
2. **Broadcasting**: The event is queued and broadcast via Pusher
3. **Real-time Reception**: The main page listens for `message-sent` events on the `chat-channel`
4. **UI Update**: New messages appear instantly in the browser

## 🛠 Components

### Event Class (`TestEvent`)
- Implements `ShouldBroadcast` interface
- Broadcasts on `chat-channel`
- Event name: `message-sent`

### Frontend JavaScript
- Connects to Pusher using credentials from environment
- Subscribes to `chat-channel`
- Listens for `message-sent` events
- Updates DOM with new messages

## 🔍 Testing Pusher Connection

Test the Pusher connection directly:
```bash
php test-pusher.php
```

## 📊 Queue Jobs

Broadcasting events are queued. Make sure the queue worker is running:
```bash
php artisan queue:work
```

## 🐛 Troubleshooting

### Messages Not Appearing?
1. **Check Queue Worker**: Ensure `php artisan queue:work` is running
2. **Check Browser Console**: Look for Pusher connection logs
3. **Verify Credentials**: Ensure Pusher credentials in `.env` are correct
4. **Clear Config**: Run `php artisan config:clear`

### Common Issues
- **Broadcasting not working**: Make sure `BroadcastServiceProvider` is registered
- **Queue not processing**: Check that database tables exist (`php artisan migrate`)
- **JavaScript errors**: Check browser console for Pusher connection issues

## 📦 Dependencies

- `pusher/pusher-php-server` - PHP SDK for Pusher
- `vlucas/phpdotenv` - Environment variable loading (for test script)

## 🎯 Features Demonstrated

- ✅ Real-time event broadcasting
- ✅ Queue-based event processing
- ✅ Frontend WebSocket connection
- ✅ Dynamic UI updates
- ✅ Error handling and debugging

---

**Happy Real-time Messaging!** 🚀
