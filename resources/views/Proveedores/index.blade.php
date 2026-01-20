@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center" style="color: #ffc107;"></h1>
    <h2 style="color: #fff;">Lista de Proveedores</h2>
    @if ($message = Session::get('success'))
        <div class="alert alert-success" style="background-color: #28a745; color: #fff;">
            <p>{{ $message }}</p>
        </div>
    @endif
    <div class="row mb-3 justify-content-between align-items-center">
        <div class="col-md-6">
            <a href="{{ route('proveedores.create') }}" class="btn btn-success mb-2">Crear Proveedor</a> <!-- Cambiado a verde -->
        </div>
        <div class="col-md-6">
            <form action="{{ route('proveedores.index') }}" method="GET" class="form-inline justify-content-end">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar proveedor..." aria-label="Buscar proveedor..." value="{{ request()->input('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="mb-3">
        <a href="{{ route('proveedores.index', ['filter' => 'nombre']) }}" class="btn btn-primary mr-2">Ordenar por nombre</a>
        <a href="{{ route('proveedores.index', ['filter' => 'producto']) }}" class="btn btn-primary mr-2">Ordenar por producto</a>
    </div>
    <table class="table table-dark">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Producto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proveedores as $proveedor)
            <tr>
                <td>{{ $proveedor->id }}</td>
                <td>{{ $proveedor->nombre }}</td>
                <td>{{ $proveedor->correo }}</td>
                <td>{{ $proveedor->telefono }}</td>
                <td>{{ $proveedor->producto }}</td>
                <td>
                    <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-primary">Editar</a>
                    <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este proveedor?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
