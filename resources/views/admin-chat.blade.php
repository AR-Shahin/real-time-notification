<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Chat</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Admin Chat</h3>
                    </div>
                    <div class="card-body">
                        <div id="messages" class="mb-3" style="height: 300px; overflow-y: scroll;">
                            @foreach($messages as $message)
                                <div class="alert alert-{{ $message->sender_type == 'admin' ? 'primary' : 'secondary' }}">
                                    <strong>{{ ucfirst($message->sender_type) }}:</strong> {{ $message->message }}
                                    <span class="text-muted float-end">{{ $message->created_at->format('H:i') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <form id="admin-form">
                            <div class="input-group mb-3">
                                <input type="text" id="admin-message" class="form-control" placeholder="Enter message">
                                <button class="btn btn-primary" type="submit">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    Pusher.logToConsole = true;
    var pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
        cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
        encrypted: true
    });
    var channel = pusher.subscribe('chat-channel');
    channel.bind('message-sent', function(data) {
        const messagesContainer = document.getElementById('messages');
        const messageElement = document.createElement('div');
        messageElement.className = `alert alert-${data.sender_type === 'admin' ? 'primary' : 'secondary'}`;
        messageElement.innerHTML = `<strong>${data.sender_type.charAt(0).toUpperCase() + data.sender_type.slice(1)}:</strong> ${data.message}
            <span class="text-muted float-end">${data.formatted_time}</span>`;
        messagesContainer.appendChild(messageElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    });

    document.getElementById('admin-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const messageInput = document.getElementById('admin-message');
        axios.post('/send-admin-message', { message: messageInput.value })
            .then(res => {
                messageInput.value = '';
            })
            .catch(err => {
                console.error(err);
            });
    });
</script>
</body>
</html>
