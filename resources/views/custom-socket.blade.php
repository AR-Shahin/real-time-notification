<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Socket.IO Chat</title>
</head>
<body>
  <h2>Chat Message Area</h2>
  <div id="messages"></div>

  <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
  <script>
    // Connect to the socket server
    const socket = io("http://localhost:3000");


    // Listen for event: message
    socket.on("message", function(data) {
      const msgBox = document.getElementById("messages");
      const el = document.createElement("p");
      el.innerText = `${data.from}: ${data.text}`;
      msgBox.appendChild(el);
      console.log(data);

    });

    socket.on('custom-event', function(data) {

      console.log(data);
    });
  </script>
</body>
</html>
