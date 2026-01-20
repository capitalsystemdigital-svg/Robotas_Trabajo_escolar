@extends('layouts.app2')

@section('content')
    <h1 class="text-white">Editar Venta para Cajero</h1>
    <form action="{{ route('cajero.sales.update', $venta->id) }}" method="POST">
        @csrf
        @method('PUT')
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
                        @foreach ($venta->productos as $index => $productoVendido)
                            <tr>
                                <td>
                                    <select name="productos[{{ $index }}][id]" class="form-control producto-select" required>
                                        <option value="">Seleccione un producto</option>
                                        @foreach ($productos as $producto)
                                            <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}" data-existencia="{{ $producto->existencia }}" {{ $producto->id == $productoVendido->id ? 'selected' : '' }}>
                                                {{ $producto->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="precio text-white">${{ $productoVendido->precio }}</td>
                                <td class="existencia text-white">{{ $productoVendido->existencia }}</td>
                                <td>
                                    <input type="number" name="productos[{{ $index }}][cantidad]" class="form-control cantidad-input" value="{{ $productoVendido->pivot->cantidad }}" min="1" required>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-row">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" id="add-row" class="btn btn-secondary mb-3">Añadir Producto</button>
                <button type="submit" class="btn btn-primary">Actualizar Venta</button>
                <p>Total Venta: <span id="total-venta" class="text-white">$0.00</span></p>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let rowIndex = {{ count($venta->productos) }};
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
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const precio = selectedOption.dataset.precio;
                    const existencia = selectedOption.dataset.existencia;

                    const row = e.target.closest('tr');
                    row.querySelector('.precio').textContent = `$${precio}`;
                    row.querySelector('.existencia').textContent = existencia;
                }
            });

            document.querySelector('#productos-table').addEventListener('input', function(e) {
                if (e.target.classList.contains('cantidad-input')) {
                    calculateTotal();
                }
            });

            document.querySelector('#productos-table').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row')) {
                    e.target.closest('tr').remove();
                    calculateTotal();
                }
            });

            function calculateTotal() {
                totalVenta = 0;
                document.querySelectorAll('.producto-select').forEach(function(select, index) {
                    const selectedOption = select.options[select.selectedIndex];
                    const precio = parseFloat(selectedOption.dataset.precio) || 0;
                    const cantidad = parseInt(document.querySelector(`input[name="productos[${index}][cantidad]"]`).value) || 0;
                    totalVenta += precio * cantidad;
                });
                document.getElementById('total-venta').textContent = `$${totalVenta.toFixed(2)}`;
            }

            calculateTotal();  // Initial calculation for existing rows
        });
    </script>
@endsection
