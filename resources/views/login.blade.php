<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="login">
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf {{-- besherming - cross-site request forgery protection --}}

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Email">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Password">

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
