@extends('layouts.app2')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-light text-dark">
                <div class="card-body text-center">
                    <h2 class="card-title">Robotas</h2>
                    <p class="card-text">
                        Calle Carretera Panamericana entronque a Guadalajara s/n, Zacatecas Centro, 98160 Zacatecas<br>
                        Tel: 493-188-9951
                    </p>
                    <hr>
                    <h3>Ticket de Venta</h3>
                    <p><strong>ID:</strong> {{ $venta->id }}</p>
                    <p><strong>Total:</strong> ${{ number_format($venta->monto_total, 2) }}</p>
                    <p><strong>Fecha de Venta:</strong> {{ $venta->fecha_venta->format('d/m/Y H:i') }}</p>
                    <hr>
                    <h4>Productos Vendidos</h4>
                    <ul class="list-group list-group-flush">
                        @foreach ($venta->productos as $producto)
                        <li class="list-group-item">
                            <strong>Producto:</strong> {{ $producto->nombre }} - {{ $producto->talla }}<br>
                            <strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}<br>
                            <strong>Cantidad:</strong> {{ $producto->pivot->cantidad }}<br>
                            <strong>Subtotal:</strong> ${{ number_format($producto->precio * $producto->pivot->cantidad, 2) }}<br>
                        </li>
                        @endforeach
                    </ul>
                    <hr>
                    <p>Gracias por su compra</p>
                    <a href="{{ route('sales.index') }}" class="btn btn-primary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
