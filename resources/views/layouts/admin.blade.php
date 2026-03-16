<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <!-- Include your CSS here -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header style="padding: 10px; background: #f1f1f1;">
        <h1>Admin Panel</h1>
        <nav>
            <a href="{{ url('/admin/newsletters') }}">Newsletters</a>
            <!-- Add more admin links here -->
        </nav>
    </header>

    <main style="padding: 20px;">
        @yield('content')
    </main>

    <!-- Include your JS here -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>