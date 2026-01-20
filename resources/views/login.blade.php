<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Robotas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('https://img.freepik.com/fotos-premium/par-botas-fondo-negro-fondo-negro_950347-15003.jpg');
            background-size: cover; /* Cubrir todo el tamaño del cuerpo */
            color: #fff; /* Color del texto */
            font-family: Arial, sans-serif; /* Fuente del texto */
            height: 100vh; /* Altura total de la ventana */
            display: flex; /* Mostrar en modo flex */
            justify-content: center; /* Centrar horizontalmente */
            align-items: center; /* Centrar verticalmente */
        }
        .card {
            background-color: rgba(0,0,0,0.7); /* Color de fondo del contenedor */
            padding: 30px; /* Espaciado interno */
            border-radius: 10px; /* Bordes redondeados */
            width: 100%; /* Ancho máximo */
            max-width: 400px; /* Ancho máximo permitido */
            box-shadow: 0 0 10px rgba(0,0,0,0.3); /* Sombra suave */
        }
        .card-title {
            color: #fff; /* Color del título */
            text-align: center; /* Alinear al centro */
            margin-bottom: 20px; /* Espaciado inferior */
        }
        .form-group label {
            color: #fff; /* Color de las etiquetas */
        }
        .form-control {
            background-color: rgba(255,255,255,0.1); /* Color de fondo del campo de entrada */
            border-color: #007bff; /* Color del borde */
            color: #fff; /* Color del texto */
        }
        .form-control:focus {
            background-color: rgba(255,255,255,0.2); /* Color de fondo al estar enfocado */
            border-color: #0056b3; /* Color del borde al estar enfocado */
            color: #fff; /* Color del texto al estar enfocado */
        }
        .btn-yellow {
            background-color: #007bff; /* Color de fondo del botón */
            border-color: #007bff; /* Color del borde del botón */
            color: #fff; /* Color del texto */
            font-size: 18px; /* Tamaño del texto */
            width: 100%; /* Ancho máximo */
            transition: all 0.3s ease-in-out; /* Transición suave */
            margin-top: 20px; /* Espaciado superior */
            padding: 15px; /* Espaciado interno */
            border-radius: 50px; /* Bordes redondeados */
            text-transform: uppercase; /* Convertir texto a mayúsculas */
        }
        .btn-yellow:hover {
            background-color: #0056b3; /* Color de fondo del botón al pasar el mouse */
            border-color: #0056b3; /* Color del borde al pasar el mouse */
            color: #fff; /* Color del texto al pasar el mouse */
            transform: scale(1.05); /* Aumentar el tamaño al pasar el mouse */
        }
    </style>
</head>
<body>

<div class="card">
    <h2 class="card-title">Iniciar Sesión</h2>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="correo">Email:</label>
            <input type="email" id="correo" name="correo" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="contraseña">Contraseña:</label>
            <input type="password" id="contraseña" name="contraseña" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-yellow">Iniciar Sesión</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
