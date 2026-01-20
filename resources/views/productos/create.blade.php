@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Producto</h2>
    
    <!-- Mostrar mensajes de error -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" required value="{{ old('nombre') }}">
            @error('nombre')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="talla">Talla:</label>
            <input type="text" class="form-control @error('talla') is-invalid @enderror" id="talla" name="talla" required value="{{ old('talla') }}">
            @error('talla')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="precio">Precio:</label>
            <input type="number" class="form-control @error('precio') is-invalid @enderror" id="precio" name="precio" step="0.01" required value="{{ old('precio') }}">
            @error('precio')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="existencia">Existencia:</label>
            <input type="number" class="form-control @error('existencia') is-invalid @enderror" id="existencia" name="existencia" required value="{{ old('existencia') }}">
            @error('existencia')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection
