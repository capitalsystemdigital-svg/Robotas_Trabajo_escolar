<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robotas Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #212529;
            color: #fff;
            font-family: Arial, sans-serif;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
        }
        .navbar-dark .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .navbar-dark .navbar-nav .nav-link:hover {
            color: #33c8d3 !important;
            transform: scale(1.1);
        }
        .bg-dark {
            background-color: #343a40 !important;
            transition: all 0.3s ease;
        }
        .container {
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        .btn-blue {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: #fff; /* Color del texto del botón */
            transition: all 0.3s ease;
        }
        .btn-blue:hover {
            background-color: #33c8d3;
            border-color: #33c8d3;
            color: #fff; /* Color del texto del botón al pasar el mouse */
            transform: scale(1.05);
        }
        .table-dark th, .table-dark td {
            color: #fff;
        }
        /* Estilos adicionales para el botón de salir */
        .btn-outline-light {
            color: #fff !important; /* Color del texto del botón en estado normal */
            background-color: transparent; /* Fondo transparente */
            border-color: transparent; /* Borde transparente */
        }
        .btn-outline-light:hover {
            color: #fff !important; /* Color del texto del botón al pasar el mouse */
            background-color: rgba(0, 0, 0, 0.1); /* Fondo negro con transparencia */
            border-color: transparent; /* Borde transparente */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/admin">Robotas</a>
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
                    <!-- Botón de salir -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-blue" href="{{ route('logout') }}">Salir</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
