<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Sistema')</title>
    {{-- Apilar estilos css --}}
    @stack('css')
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
    <header>
        <h1 class="texto-rojo">Bienvenido al Sistema</h1>
    </header>
    @include('partials.menu')
    <main>
        @yield('contenido')
    </main>
    <footer>
        <p>Derechos reservados &copy; 2024</p>
    </footer>

    {{-- Apilar scripts js --}}
    @stack('scripts')
</body>
</html>