<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MLP To-Do</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
<div class="container">
    <div class="navbar">
        <img src="{{ asset('assets/logo.png') }}" alt="MLP Logo">
    </div>
</div>

<main class="flex-grow-1">
    @yield('content')
</main>

<footer class="bg-light py-3 mt-auto">
    <div class="container">
        <p class="text-center mb-0">
            Copyright &copy; 2025 All Rights Reserved
        </p>
    </div>
</footer>
</body>
</html>
