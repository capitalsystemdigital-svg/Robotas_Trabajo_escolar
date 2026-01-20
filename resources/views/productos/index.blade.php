@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center" style="color: #ffffff;">Productos</h1>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <div class="row mb-3 justify-content-between align-items-center">
        <div class="col-md-6">
            <a href="{{ route('productos.create') }}" class="btn btn-success">Crear Producto</a>
        </div>
        <div class="col-md-6">
            <form action="{{ route('productos.index') }}" method="GET" class="form-inline justify-content-end">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar producto..." aria-label="Buscar producto..." value="{{ request()->input('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <a href="{{ route('productos.index', ['filter' => 'abc']) }}" class="btn btn-primary mr-2">Ordenar por nombre</a>
        <a href="{{ route('productos.index', ['filter' => 'existencia']) }}" class="btn btn-primary mr-2">Ordenar por existencia</a>
        <a href="{{ route('productos.index', ['filter' => 'talla']) }}" class="btn btn-primary mr-2">Ordenar por talla</a>
        <a href="{{ route('productos.index', ['filter' => 'no_existencia']) }}" class="btn btn-danger">Productos sin existencia</a>
    </div>

    <table class="table table-dark">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Talla</th>
                <th>Precio</th>
                <th>Existencia</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->talla }}</td>
                <td>{{ $producto->precio }}</td>
                <td>
                    @if ($producto->existencia < 0)
                        <span class="badge badge-danger">Existencia negativa</span>
                    @elseif ($producto->existencia == 0)
                        <span class="badge badge-warning">Existencia cero</span>
                    @else
                        {{ $producto->existencia }}
                    @endif
                </td>
                <td>
                    <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-primary">Editar</a>
                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No hay productos disponibles.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
