@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center" style="color: #ffc107;"></h1>
    <h2 style="color: #fff;">Lista de Usuarios</h2>

    @if ($message = Session::get('success'))
        <div class="alert alert-success" style="background-color: #28a745; color: #fff;">
            <p>{{ $message }}</p>
        </div>
    @endif

    <div class="row mb-3 justify-content-between align-items-center">
        <div class="col-md-6">
            <a href="{{ route('usuarios.create') }}" class="btn btn-success mb-2">Crear Usuario</a>
        </div>
        <div class="col-md-6">
            <form action="{{ route('usuarios.index') }}" method="GET" class="form-inline justify-content-end">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar usuario..." aria-label="Buscar usuario..." value="{{ request()->input('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <a href="{{ route('usuarios.index', ['filter' => 'administradores']) }}" class="btn btn-primary mr-2">Mostrar Administradores</a>
        <a href="{{ route('usuarios.index', ['filter' => 'cajeros']) }}" class="btn btn-primary mr-2">Mostrar Cajeros</a>
        <a href="{{ route('usuarios.index', ['filter' => 'abc']) }}" class="btn btn-primary">Ordenar por nombre</a>
    </div>

    <table class="table table-dark">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->nombre }}</td>
                <td>{{ $usuario->correo }}</td>
                <td>{{ $usuario->rol }}</td>
                <td>
                    <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-primary">Editar</a>
                    <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
