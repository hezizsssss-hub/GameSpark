<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div>
            @if (auth()->user()?->is_admin)
                <x-admin_navbar />
            @else
                <x-user_navbar />
            @endif
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer>
        <p>© {{ date('Y') }} GameSpark. All rights reserved.</p>
    </footer>
</body>
</html>
