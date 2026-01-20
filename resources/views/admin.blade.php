<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Robotas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('https://img.freepik.com/fotos-premium/par-botas-fondo-negro-fondo-negro_950347-15003.jpg');
            background-size: cover; /* Cubrir todo el tamaño del cuerpo */
            color: #fff; /* Color del texto */
            font-family: Arial, sans-serif; /* Fuente del texto */
        }
        .navbar-brand {
            color: #fff !important; /* Color del texto del logo */
            font-weight: bold; /* Fuente negrita para el logo */
        }
        .navbar-dark .navbar-nav .nav-link {
            color: #fff !important; /* Color de los enlaces en la barra de navegación */
            font-weight: bold; /* Fuente negrita para los enlaces en la barra de navegación */
            font-size: 18px; /* Tamaño del texto */
        }
        .navbar-dark .navbar-nav .nav-link:hover {
            color: #2279a8 !important; /* Color de los enlaces al pasar el mouse */
        }
        .bg-dark {
            background-color: rgba(0,0,0,0.7) !important; /* Color de fondo de la barra de navegación */
        }
        .container {
            margin-top: 50px; /* Espacio superior entre la barra de navegación y el contenido */
        }
        .btn-blue {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: #fff;
            font-size: 24px; /* Tamaño del texto */
            transition: all 0.3s ease-in-out; /* Transición suave */
            margin: 20px; /* Espaciado entre los botones */
            padding: 15px 30px; /* Espaciado interno */
            border-radius: 50px; /* Bordes redondeados */
            text-transform: uppercase; /* Convertir texto a mayúsculas */
        }
        .btn-blue:hover {
            background-color: #33c8d3;
            border-color: #33c8d3;
            transform: scale(1.1); /* Aumentar el tamaño al pasar el mouse */
        }
        .table-dark th, .table-dark td {
            color: #fff; /* Color de texto en las tablas */
        }
        footer {
            background-color: rgba(0,0,0,0.7); /* Color de fondo del pie de página */
            color: #fff; /* Color del texto del pie de página */
            padding: 40px 0; /* Espaciado interno */
            text-align: center; /* Alinear el texto al centro */
            position: fixed; /* Fijar en la parte inferior de la ventana */
            width: 100%; /* Ancho completo */
            bottom: 0; /* Alinear en la parte inferior */
            font-size: 16px; /* Tamaño del texto */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Robotas</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('productos.index') }}">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sales.index') }}">Ventas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('proveedores.index') }}">Proveedores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('usuarios.index') }}">Usuarios</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container text-center">
        <!-- Botones en la página principal -->
        <a href="{{ route('productos.index') }}" class="btn btn-blue">Administrar Productos</a>
        <a href="{{ route('sales.index') }}" class="btn btn-blue">Administrar Ventas</a>
        <a href="{{ route('proveedores.index') }}" class="btn btn-blue">Administrar Proveedores</a>
        <a href="{{ route('usuarios.index') }}" class="btn btn-blue">Administrar Usuarios</a>
        <a class="nav-link btn btn-outline-light btn-blue" href="{{ route('logout') }}">Salir</a>

        <!-- Contenido de tu vista -->
        @yield('content')
    </div>

    <footer>
        <div class="container">
            <p>Hecho por: Rodolfo Roman Cruz y Roberto Torres Santa Cruz</p>
            <p>Contacto: rodolforonan@gmail.com | Teléfono: 4931889951</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
