@extends('layouts.app2')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-transparent text-white">
                <div class="card-header">
                    Detalles de Venta
                </div>

                <div class="card-body">
                    <p><strong>ID:</strong> {{ $venta->id }}</p>
                    <p><strong>Total:</strong> ${{ number_format($venta->monto_total, 2) }}</p>
                    <p><strong>Fecha de Venta:</strong> {{ $venta->fecha_venta->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="card mt-4 bg-transparent text-white">
                <div class="card-header">
                    Productos Vendidos
                </div>

                <div class="card-body">
                    <ul class="list-group text-white">
                        @foreach ($venta->productos as $producto)
                        <li class="list-group-item bg-transparent">
                            <strong>Producto:</strong> {{ $producto->nombre }} - {{ $producto->talla }}<br>
                            <strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}<br>
                            <strong>Cantidad:</strong> {{ $producto->pivot->cantidad }}<br>
                            <!-- Agrega aquí cualquier otro detalle del producto que desees mostrar -->
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <!-- Add this button in your resources/views/cajero/sales/show.blade.php -->
<a href="{{ route('cajero.sales.ticket', $venta->id) }}" class="btn btn-primary">Generar Ticket</a>



            <div class="mt-4">
                <a href="{{ route('cajero.sales.export-pdf', $venta->id) }}" class="btn btn-primary">Imprimir ticket</a>

                <a href="{{ route('cajero.sales.index') }}" class="btn btn-secondary">Volver al Listado</a>
            </div>
        </div>
    </div>
</div>
@endsection
