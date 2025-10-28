<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Заказы')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Мой проект</a>
    </div>
</nav>

<main class="container">
    @yield('content')
</main>

<footer class="text-center mt-5 mb-3">
    <small>&copy; {{ date('Y') }} Мой проект</small>
</footer>
</body>
</html>
