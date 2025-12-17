
<?php include('config/constants.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Chat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap">
    <style>
        /* General Styles */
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

        .chat-messages .message.user {
            justify-content: flex-end; /* Pesan User di kanan */
        }

        .chat-messages .message.admin {
            justify-content: flex-start; /* Pesan Admin di kiri */
        }

        .chat-messages .message .content {
            padding: 10px 20px;
            border-radius: 20px;
            max-width: 70%;
        }

        .chat-messages .message.user .content {
            background-color: #d4f8e8; /* Hijau untuk User */
            text-align: right;
        }

        .chat-messages .message.admin .content {
            background-color: #f7f9fc; /* Putih untuk Admin */
            text-align: left;
        }

        .chat-messages .message .content p {
            margin: 0;
        }

        .chat-messages .message .content .time {
            font-size: 12px;
            color: #a0a4a8;
            margin-top: 5px;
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
            <div class="chat-header"><h2>Contact Chat</h2>
                <button class="back-button" onclick="window.location.href='../../food-order/'">
                    <i class="fas fa-arrow-left"></i>
                </button>
            </div>

            <div class="chat-messages" id="chat-messages"></div>
            <div class="chat-input">
                <input id="message-input" placeholder="Write your message..." type="text" />
                <button id="send-button"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
    <script>
        const senderType = 'User';

        // Send message
        document.getElementById('send-button').addEventListener('click', function () {
            const input = document.getElementById('message-input');
            const messageText = input.value;
            if (messageText.trim() !== '') {
                fetch('config/send_message.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: messageText, sender: senderType })
                });
                input.value = '';
            }
        });

        // Fetch messages
        function fetchMessages() {
            fetch('config/fetch_messages.php')
                .then(response => response.json())
                .then(data => {
                    const chatMessages = document.getElementById('chat-messages');
                    chatMessages.innerHTML = '';
                    data.forEach(msg => {
                        const messageElement = document.createElement('div');
                        messageElement.classList.add('message', msg.sender === 'Admin' ? 'admin' : 'user');
                        messageElement.innerHTML = `
                            <div class="content">
                                <p>${msg.message}</p>
                                <div class="time">${msg.sender}, ${new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
                            </div>`;
                        chatMessages.appendChild(messageElement);
                    });

                    // Scroll otomatis ke bawah
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                });
        }

        // Refresh messages every 2 seconds
        setInterval(fetchMessages, 2000);
    </script>
</body>
</html>
