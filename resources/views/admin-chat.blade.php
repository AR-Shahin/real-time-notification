<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Chat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
</head>
<body>
<div class="container mt-5">
  <h3>Admin Chat</h3>

  <div id="messages" style="height: 400px; overflow-y: auto; background: #eee; padding: 10px; border-radius: 5px;">
    @foreach($messages as $message)
      <div style="margin-bottom:10px; max-width: 75%;
          background: {{ $message->sender_type === 'admin' ? '#0d6efd' : '#6c757d' }};
          color: white; padding: 10px; border-radius: 10px;
          align-self: {{ $message->sender_type === 'admin' ? 'flex-end' : 'flex-start' }};
          ">
        <strong>{{ ucfirst($message->sender_type) }}</strong>: {{ $message->message }}
        <div style="font-size: 0.8em; opacity: 0.8;">{{ $message->created_at->format('H:i') }}</div>
      </div>
    @endforeach
  </div>

  <form id="chat-form" style="margin-top: 10px;">
    <input type="text" id="message-input" class="form-control" placeholder="Type message..." autocomplete="off" />
    <button class="btn btn-primary mt-2" type="submit">Send</button>
  </form>
</div>

<script>
  const socket = io('http://localhost:3000');

  const messagesDiv = document.getElementById('messages');
  const form = document.getElementById('chat-form');
  const input = document.getElementById('message-input');

  function appendMessage(data) {
    const msgDiv = document.createElement('div');
    msgDiv.style.marginBottom = '10px';
    msgDiv.style.maxWidth = '75%';
    msgDiv.style.color = 'white';
    msgDiv.style.padding = '10px';
    msgDiv.style.borderRadius = '10px';
    msgDiv.style.background = data.sender_type === 'admin' ? '#0d6efd' : '#6c757d';
    msgDiv.style.alignSelf = data.sender_type === 'admin' ? 'flex-end' : 'flex-start';

    msgDiv.innerHTML = `<strong>${data.sender_type.charAt(0).toUpperCase() + data.sender_type.slice(1)}</strong>: ${data.message}
      <div style="font-size: 0.8em; opacity: 0.8;">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>`;

    messagesDiv.appendChild(msgDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  }

  form.addEventListener('submit', e => {
    e.preventDefault();

    const message = input.value.trim();
    if (!message) return;

    const data = {
      sender_type: 'admin',
      message,
    };

    socket.emit('send-message', data);
    input.value = '';
  });

  socket.on('receive-message', data => {
    appendMessage(data);
  });
</script>
</body>
</html>
