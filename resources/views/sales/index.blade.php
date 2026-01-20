@extends('layouts.app')

@section('content')
    <h1 class="text-white">Listado de Ventas</h1>
    <a href="{{ route('sales.create') }}" class="btn btn-primary mb-3">Nueva Venta</a>

    <!-- Formulario de Filtros -->
    <form method="GET" action="{{ route('sales.index') }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <label for="date" class="text-white">Fecha específica</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-4">
                <label for="month" class="text-white">Mes</label>
                <input type="month" name="month" id="month" class="form-control" value="{{ request('month') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary ml-2">Mostrar Todas</a>
            </div>
        </div>
    </form>

    <!-- Mostrar Total de Ventas -->
    <div class="mb-4">
        <h3 class="text-white">Total de Ventas: ${{ number_format($totalVentas, 2) }}</h3>
    </div>

    <!-- Tabla de Ventas -->
    <table class="table table-striped table-dark">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Monto Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventas as $venta)
                <tr>
                    <td>{{ $venta->id }}</td>
                    <td>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</td>
                    <td>${{ number_format($venta->monto_total, 2) }}</td>
                    <td>
                        <a href="{{ route('sales.show', $venta->id) }}" class="btn btn-info">Ver</a>
                        <a href="{{ route('sales.edit', $venta->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('sales.destroy', $venta->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-white">No se encontraron ventas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
