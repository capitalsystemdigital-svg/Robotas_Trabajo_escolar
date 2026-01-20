@extends('layouts.app')

@section('content')
    <h1 class="text-white">Editar Venta</h1>
    <form action="{{ route('sales.update', $venta->id) }}" method="POST">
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
                        @foreach ($venta->productos as $index => $producto)
                            <tr>
                                <td>
                                    <select name="productos[{{ $index }}][id]" class="form-control producto-select" required>
                                        <option value="">Seleccione un producto</option>
                                        @foreach ($productos as $prod)
                                            <option value="{{ $prod->id }}" data-precio="{{ $prod->precio }}" data-existencia="{{ $prod->existencia }}" {{ $prod->id == $producto->id ? 'selected' : '' }}>
                                                {{ $prod->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="precio text-white">${{ $producto->precio }}</td>
                                <td class="existencia text-white">{{ $producto->existencia }}</td>
                                <td>
                                    <input type="number" name="productos[{{ $index }}][cantidad]" class="form-control cantidad-input" min="1" value="{{ $producto->pivot->cantidad }}" required>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-row">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" id="add-row" class="btn btn-secondary mb-3">Añadir Producto</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let rowIndex = {{ $venta->productos->count() }};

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
                }
            });

            document.querySelector('#productos-table').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row')) {
                    e.target.closest('tr').remove();
                }
            });
        });
    </script>
@endsection
