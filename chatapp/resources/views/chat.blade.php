<!DOCTYPE html>
<html>
<head>
    <title>Group Chat</title>

    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
</head>
<body>

<h2>💬 Group Chat</h2>

@if(session('user') && session('user')->role == 'admin')
    <form method="POST" action="/chat/delete-all" onsubmit="return confirm('Are you sure you want to delete ALL messages? This cannot be undone.');" style="margin-bottom: 10px;">
        @csrf
        <button type="submit" style="background: #f44336; color: white;" class="delete-btn">🗑 Delete All Messages</button>
    </form>
@endif

<div class="chat-box" id="chatBox"></div>

<form method="POST" action="/chat/send">
    @csrf
    <input type="text" name="message" required placeholder="Type message...">
    <button>Send</button>
</form>

<br>
<a href="/dashboard">⬅ Back</a>

<script>
const currentUsername = "{{ session('user')->username ?? '' }}";

function loadMessages() {
    fetch('/chat/messages')
        .then(response => response.json())
        .then(messages => {

            let chatBox = document.getElementById('chatBox');
            chatBox.innerHTML = '';

            messages.forEach(msg => {
                let alignmentClass = (msg.user.username === currentUsername) ? 'my-message' : 'other-message';

                chatBox.innerHTML += `
                    <div class="message ${alignmentClass}">
                        <strong>${msg.user.username}</strong><br>
                        ${msg.message}
                    </div>
                `;
            });

            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

setInterval(loadMessages, 2000);

loadMessages();


</script>

</body>
</html>