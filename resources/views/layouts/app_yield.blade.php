<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Saya - @yield('title')</title>
</head>
<body>
    <header>
        <h1>Aplikasi Laravel</h1>
    </header>

    <div class="content">
        @yield(content)
    </div>

    <footer>
        <p>&copy; 2025 aplikasi saya </p>
    </footer>
    
</body>
</html>