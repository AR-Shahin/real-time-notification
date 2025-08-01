<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Group Chat</title>
    <style>
        .username-badge {
            font-weight: bold;
            color: #0d6efd;
        }
        .my-message {
            background-color: #e3f2fd !important;
            border-left: 4px solid #2196f3;
        }
        .other-message {
            background-color: #f5f5f5 !important;
            border-left: 4px solid #9e9e9e;
        }
        .online-users {
            max-height: 200px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <!-- Username Setup Modal -->
                <div id="username-modal" class="card" style="display: block;">
                    <div class="card-header">
                        <h3>Join Group Chat</h3>
                    </div>
                    <div class="card-body text-center">
                        <p>Enter your username to join the group chat:</p>
                        <div class="input-group mb-3">
                            <input type="text" id="username-input" class="form-control" placeholder="Your username" maxlength="50">
                            <button class="btn btn-success" id="join-chat">Join Chat</button>
                        </div>
                    </div>
                </div>

                <!-- Chat Interface -->
                <div id="chat-interface" class="card" style="display: none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Group Chat</h3>
                        <div>
                            <span class="badge bg-success" id="current-user"></span>
                            <button class="btn btn-sm btn-outline-secondary" id="leave-chat">Leave</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">
                                <div id="messages" class="mb-3" style="height: 300px; overflow-y: scroll; border: 1px solid #dee2e6; padding: 10px; border-radius: 5px;">
                                    @foreach($messages as $message)
                                        <div class="alert other-message mb-2 py-2">
                                            <span class="username-badge">{{ $message->username }}:</span> {{ $message->message }}
                                            <span class="text-muted float-end">{{ $message->created_at->format('H:i') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <form id="message-form">
                                    <div class="input-group">
                                        <input type="text" id="message-input" class="form-control" placeholder="Type your message..." maxlength="1000">
                                        <button class="btn btn-primary" type="submit">Send</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Active Users</h6>
                                    </div>
                                    <div class="card-body online-users" id="online-users">
                                        <small class="text-muted">Users will appear when they send messages</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    let currentUsername = '';
    let activeUsers = new Set();
    let pusher, channel;

    // Username setup
    document.getElementById('join-chat').addEventListener('click', function() {
        const usernameInput = document.getElementById('username-input');
        const username = usernameInput.value.trim();
        
        if (username.length < 2) {
            alert('Username must be at least 2 characters long');
            return;
        }
        
        currentUsername = username;
        document.getElementById('current-user').textContent = username;
        document.getElementById('username-modal').style.display = 'none';
        document.getElementById('chat-interface').style.display = 'block';
        
        // Initialize Pusher after username is set
        initializePusher();
        
        // Auto-scroll to bottom
        const messagesContainer = document.getElementById('messages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    });

    // Leave chat
    document.getElementById('leave-chat').addEventListener('click', function() {
        if (confirm('Are you sure you want to leave the chat?')) {
            currentUsername = '';
            activeUsers.clear();
            document.getElementById('username-modal').style.display = 'block';
            document.getElementById('chat-interface').style.display = 'none';
            document.getElementById('username-input').value = '';
            
            // Disconnect Pusher
            if (pusher) {
                pusher.disconnect();
            }
        }
    });

    // Enter key for username
    document.getElementById('username-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('join-chat').click();
        }
    });

    // Initialize Pusher connection
    function initializePusher() {
        Pusher.logToConsole = true;
        pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
            cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
            encrypted: true
        });
        
        channel = pusher.subscribe('group-chat-channel');
        channel.bind('group-message-sent', function(data) {
            addMessageToChat(data);
            updateActiveUsers(data.username);
        });
    }

    // Add message to chat
    function addMessageToChat(data) {
        const messagesContainer = document.getElementById('messages');
        const messageElement = document.createElement('div');
        
        const isMyMessage = data.username === currentUsername;
        messageElement.className = `alert ${isMyMessage ? 'my-message' : 'other-message'} mb-2 py-2`;
        
        messageElement.innerHTML = `
            <span class="username-badge">${data.username}:</span> ${data.message}
            <span class="text-muted float-end">${data.formatted_time}</span>
        `;
        
        messagesContainer.appendChild(messageElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Update active users list
    function updateActiveUsers(username) {
        activeUsers.add(username);
        const onlineUsersContainer = document.getElementById('online-users');
        
        if (activeUsers.size > 0) {
            onlineUsersContainer.innerHTML = '';
            activeUsers.forEach(user => {
                const userElement = document.createElement('div');
                userElement.className = `badge ${user === currentUsername ? 'bg-primary' : 'bg-secondary'} mb-1 me-1`;
                userElement.textContent = user === currentUsername ? `${user} (You)` : user;
                onlineUsersContainer.appendChild(userElement);
            });
        }
    }

    // Send message
    document.getElementById('message-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const messageInput = document.getElementById('message-input');
        const message = messageInput.value.trim();
        
        if (!message) {
            return;
        }
        
        axios.post('/send-group-message', { 
            username: currentUsername, 
            message: message 
        })
        .then(res => {
            messageInput.value = '';
        })
        .catch(err => {
            console.error(err);
            alert('Failed to send message. Please try again.');
        });
    });

    // Initialize active users from existing messages
    @if($messages->count() > 0)
        @foreach($messages->unique('username') as $message)
            activeUsers.add('{{ $message->username }}');
        @endforeach
    @endif
</script>
</body>
</html>
