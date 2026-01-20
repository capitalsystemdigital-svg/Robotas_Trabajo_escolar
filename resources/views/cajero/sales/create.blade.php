@extends('layouts.app2')

@section('content')
    <h1 class="text-white">Crear Venta para Cajero</h1>
    <form action="{{ route('cajero.sales.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered" id="productos-table">
                    <thead>
                        <tr>
                            <th class="text-white">Producto</th>
                            <th class="text-white">Precio</th>
                            <th class="text-white">Existencia</th>
                            <th class="text-white">Cantidad</th>
                            <th class="text-white">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="productos[0][id]" class="form-control producto-select" required>
                                    <option value="">Seleccione un producto</option>
                                    @foreach ($productos as $producto)
                                        <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}" data-existencia="{{ $producto->existencia }}">
                                            {{ $producto->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="precio text-white"></td>
                            <td class="existencia text-white"></td>
                            <td>
                                <input type="number" name="productos[0][cantidad]" class="form-control cantidad-input" min="1" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger remove-row">&times;</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" id="add-row" class="btn btn-secondary mb-3">Añadir Producto</button>
                <button type="submit" class="btn btn-primary">Guardar Venta</button>
                <p>Total Venta: <span id="total-venta" class="text-white">$0.00</span></p>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let rowIndex = 1;
            let totalVenta = 0;

            document.getElementById('add-row').addEventListener('click', function() {
                let newRow = `
                    <tr>
                        <td>
                            <select name="productos[${rowIndex}][id]" class="form-control producto-select" required>
                                <option value="">Seleccione un producto</option>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}" data-existencia="{{ $producto->existencia }}">
                                        {{ $producto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td class="precio text-white"></td>
                        <td class="existencia text-white"></td>
                        <td>
                            <input type="number" name="productos[${rowIndex}][cantidad]" class="form-control cantidad-input" min="1" required>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger remove-row">&times;</button>
                        </td>
                    </tr>
                `;
                document.querySelector('#productos-table tbody').insertAdjacentHTML('beforeend', newRow);
                rowIndex++;
            });

            document.querySelector('#productos-table').addEventListener('change', function(e) {
                if (e.target.classList.contains('producto-select')) {
                    const selectedOption = e.target.selectedOptions[0];
                    const precio = selectedOption.dataset.precio;
                    const existencia = selectedOption.dataset.existencia;

                    const row = e.target.closest('tr');
                    row.querySelector('.precio').textContent = `$${precio}`;
                    row.querySelector('.existencia').textContent = existencia;
                    row.querySelector('.cantidad-input').max = existencia;

                    actualizarTotalVenta();
                }
            });

            document.querySelector('#productos-table').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row')) {
                    e.target.closest('tr').remove();
                    actualizarTotalVenta();
                }
            });

            document.querySelector('#productos-table').addEventListener('input', function(e) {
                if (e.target.classList.contains('cantidad-input')) {
                    const selectedRow = e.target.closest('tr');
                    const existencia = parseInt(selectedRow.querySelector('.existencia').textContent);
                    let cantidad = parseInt(e.target.value);

                    if (cantidad > existencia) {
                        e.target.value = existencia;
                    }

                    actualizarTotalVenta();
                }
            });

            function actualizarTotalVenta() {
                totalVenta = 0;
                document.querySelectorAll('.cantidad-input').forEach(input => {
                    const selectedRow = input.closest('tr');
                    const cantidad = parseInt(input.value);
                    const precio = parseFloat(selectedRow.querySelector('.precio').textContent.replace('$', ''));
                    totalVenta += cantidad * precio;
                });
                document.getElementById('total-venta').textContent = `$${totalVenta.toFixed(2)}`;
            }
        });
    </script>
@endsection
