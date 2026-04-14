<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title")</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <h1 class="logo">Aijom</h1>
            <ul class="nav-links" id="navLinks" role="navigation">
                <li><a href="/">Inicio</a></li>
                <li><a href="/servicio">Servicios</a></li>
                <li><a href="/galeria">Galeria</a></li>
                <li><a href="/contacto">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        @section('sidebar')
            <aside class="sidebar">
                <h3>Menu</h3>
                <p>General information section</p>
            </aside>
        @show

        @yield("content")
    </main>
    <footer>
    <p>&copy; 2026 Aijom. Todos los derechos reservados </p></footer>
</body>
</html>
<script src="{{ asset('js/piti.js') }}"></script>