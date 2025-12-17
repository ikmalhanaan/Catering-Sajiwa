<?php include('partials/menu.php'); ?>
<?php include('../config/constants.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Chat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #e9eef2;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            display: flex;
            width: 90%;
            height: 90%;
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .chat-area {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .chat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e0e6ed;
        }

        .chat-header h2 {
            font-size: 18px;
            margin: 0;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .chat-messages .message {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .chat-messages .message .content {
            background-color: #f7f9fc;
            padding: 10px 20px;
            border-radius: 20px;
            max-width: 70%;
        }

        .chat-messages .message .content p {
            margin: 0;
        }

        .chat-messages .message .content .time {
            font-size: 12px;
            color: #a0a4a8;
            margin-top: 5px;
        }

        .chat-messages .message.admin .content {
            background-color: #d4f8e8;
            margin-left: auto;
        }

        .chat-input {
            display: flex;
            align-items: center;
            padding: 20px;
            border-top: 1px solid #e0e6ed;
        }

        .chat-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #e0e6ed;
            border-radius: 20px;
            margin-right: 10px;
        }

        .chat-input button {
            background-color: #34c759;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            color: #fff;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="chat-area">
            <div class="chat-header"><h2>Admin Chat</h2></div>
            <div class="chat-messages" id="chat-messages"></div>
            <div class="chat-input">
                <input id="message-input" placeholder="Write your message..." type="text"/>
                <button id="send-button"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
    <script>
        const senderType = 'Admin';

        document.getElementById('send-button').addEventListener('click', function() {
            const input = document.getElementById('message-input');
            const messageText = input.value;
            if (messageText.trim() !== '') {
                fetch('../config/send_message.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: messageText, sender: senderType })
                });
                input.value = '';
            }
        });

        function fetchMessages() {
            fetch('../config/fetch_messages.php')
                .then(response => response.json())
                .then(data => {
                    const chatMessages = document.getElementById('chat-messages');
                    chatMessages.innerHTML = '';
                    data.forEach(msg => {
                        const messageElement = document.createElement('div');
                        messageElement.classList.add('message', msg.sender === 'Admin' ? 'admin' : 'self');
                        messageElement.innerHTML = `
                            <div class="content">
                                <p>${msg.message}</p>
                                <div class="time">${msg.sender}, ${new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
                            </div>`;
                        chatMessages.appendChild(messageElement);
                    });
                });
        }

        setInterval(fetchMessages, 2000);
    </script>
</body>
</html>
