@extends('layouts.app')

@section('content')
    <h1>Nuevo Producto</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}">
            @error('nombre')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="precio">Precio (€) *</label>
            <input type="number" id="precio" name="precio" step="0.01" value="{{ old('precio') }}">
            @error('precio')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stock *</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock') }}">
            @error('stock')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
