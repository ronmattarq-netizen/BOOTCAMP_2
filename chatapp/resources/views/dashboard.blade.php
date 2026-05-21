<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome {{ session('user')->username }}</h2>

<a href="/chat">💬 Enter Chat</a><br><br>

@if(session('user')->role == 'admin')
    <a href="/admin">⚙️ Admin Panel</a><br><br>
@endif

<a href="/logout">Logout</a>

</body>
</html>