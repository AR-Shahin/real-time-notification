#!/bin/bash

echo "🚀 Starting Laravel Development Environment..."
echo "📡 Pusher Real-time Messaging Setup"
echo "=================================="

# Start Laravel development server in background
echo "🌐 Starting Laravel server on http://localhost:8000..."
php artisan serve --host=127.0.0.1 --port=8000 &
SERVER_PID=$!

# Wait a moment for server to start
sleep 2

# Start queue worker
echo "⚡ Starting queue worker..."
php artisan queue:work --tries=3 --timeout=60 &
QUEUE_PID=$!

echo ""
echo "✅ Setup Complete!"
echo "=================================="
echo "🏠 Main Page: http://localhost:8000"
echo "🔧 Admin Trigger: http://localhost:8000/admin"
echo ""
echo "📋 Instructions:"
echo "1. Open http://localhost:8000 in your browser"
echo "2. In another tab, visit http://localhost:8000/admin to trigger events"
echo "3. Watch the real-time messages appear on the main page!"
echo ""
echo "💡 Press Ctrl+C to stop both services"
echo "=================================="

# Function to cleanup processes on exit
cleanup() {
    echo ""
    echo "🛑 Stopping services..."
    kill $SERVER_PID 2>/dev/null
    kill $QUEUE_PID 2>/dev/null
    echo "✅ Services stopped. Goodbye!"
    exit 0
}

# Setup trap to cleanup on Ctrl+C
trap cleanup SIGINT SIGTERM

# Wait for processes
wait
