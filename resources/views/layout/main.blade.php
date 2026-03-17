<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaraBnb</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    @include('layout.header')

    <main>
        @yield('content')
    </main>

    @include('layout.footer')
</body>
</html>