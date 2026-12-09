<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT Cibedug 3 Sejahtera')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-white font-sans text-forest antialiased">

    @yield('navbar')

    <main>
        @yield('content')
    </main>

    @yield('footer')

    @stack('scripts')

</body>
</html>
