<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - Wonogiri Trip</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <header class="pt-4 pb-2 text-center">
        <h2 class="h4 fw-bold mb-0">Wonogiri Trip</h2>
        <p class="text-muted small mb-0">Tes LKS 4</p>
    </header>

    <main class="flex-grow-1 d-flex align-items-center">
        @yield('content')
    </main>

    <footer class="py-3 text-center text-muted small">
        © {{ date('Y') }}. All rights reserved.
    </footer>

    @stack('scripts')
</body>
</html>