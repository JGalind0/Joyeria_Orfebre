<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joyería El Orfebre</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <header>
        <h1>Joyería El Orfebre 💎</h1>
        <nav>
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ url('/productos') }}">Productos</a>
            <a href="{{ url('/contacto') }}">Contacto</a>
            <a href="{{ url('/carrito') }}">Carrito</a>
            @if(session('cliente_id'))
                <a href="{{ url('/perfil') }}">Perfil ({{ session('cliente_nombre') }})</a>
                <a href="{{ url('/logout') }}">Salir</a>
            @else
                <a href="{{ url('/login') }}">Ingresar</a>
                <a href="{{ url('/registro') }}">Registrarse</a>
            @endif
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© 2025 Joyería El Orfebre</p>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
