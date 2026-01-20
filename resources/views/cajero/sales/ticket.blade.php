
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 14px;
    }
    .card {
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .card-title {
        font-size: 24px;
        margin-bottom: 10px;
    }
    .card-text {
        font-size: 16px;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .table th, .table td {
        border: 1px solid #ccc;
        padding: 8px;
    }
    .table th {
        background-color: #f2f2f2;
        text-align: left;
    }
</style>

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
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($venta->productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }} - {{ $producto->talla }}</td>
                                <td>${{ number_format($producto->precio, 2) }}</td>
                                <td>{{ $producto->pivot->cantidad }}</td>
                                <td>${{ number_format($producto->precio * $producto->pivot->cantidad, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <hr>
                    <p>Gracias por su compra</p>
                </div>
            </div>
        </div>
    </div>
</div>
