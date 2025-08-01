<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Real-time Messages</h3>
                    </div>
                    <div class="card-body">
                        <div id="messages" class="mb-3">
                            <div class="alert alert-info">Waiting for messages...</div>
                        </div>
                        <hr>
                        <h5>Available Chat Systems:</h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h6>Admin-User Chat</h6>
                                        <p class="small">Private chat between admin and user</p>
                                        <a href="/admin-chat" class="btn btn-primary btn-sm">Admin Chat</a>
                                        <a href="/user-chat" class="btn btn-success btn-sm">User Chat</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h6>Group Chat</h6>
                                        <p class="small">Multi-user public group chat</p>
                                        <a href="/group-chat" class="btn btn-warning btn-sm">Join Group Chat</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h6>Test Broadcasting</h6>
                                        <p class="small">Test real-time events</p>
                                        <a href="/admin" class="btn btn-info btn-sm">Trigger Event</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    Pusher.logToConsole = true;
    var pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
        cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
        encrypted: true
    });
    var channel = pusher.subscribe('chat-channel');
    channel.bind('message-sent', function(data) {
        console.log('Received message:', data);
        
        // Get the messages container
        const messagesContainer = document.getElementById('messages');
        
        // Create a new message element
        const messageElement = document.createElement('div');
        messageElement.className = 'alert alert-success';
        messageElement.innerHTML = `
            <strong>New Message:</strong> ${data.message}
            <small class="text-muted d-block">Received at: ${new Date().toLocaleTimeString()}</small>
        `;
        
        // Clear the "waiting" message if it exists
        const waitingMessage = messagesContainer.querySelector('.alert-info');
        if (waitingMessage) {
            waitingMessage.remove();
        }
        
        // Add the new message to the top
        messagesContainer.insertBefore(messageElement, messagesContainer.firstChild);
    });
   // console.log(pusher)

</script>
</html>
