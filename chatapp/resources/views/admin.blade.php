<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>

<h2>Pending Users</h2>

@foreach($users as $user)
    <p>
        {{ $user->username }}

        <form method="POST" action="/approve/{{ $user->id }}">
            @csrf
            <button>Approve</button>
        </form>
    </p>
@endforeach

<a href="/dashboard">⬅ Back</a>

</body>
</html>