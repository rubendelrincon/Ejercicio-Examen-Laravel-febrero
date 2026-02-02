@extends('layouts.app')

@section('content')
    <h1>Listado de Productos</h1>

    {{-- Mostrar mensaje de éxito si existe --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin: 20px 0;">
        <a href="{{ route('products.create') }}" class="btn btn-primary">Nuevo Producto</a>
    </div>

    @if($products->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->nombre }}</td>
                        <td>€{{ number_format($product->precio, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-success">Editar</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" 
                                      onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Paginación --}}
        <div style="margin-top: 20px; text-align: center;">
            {{ $products->links() }}
        </div>
    @else
        <p style="text-align: center; padding: 40px;">No hay productos registrados.</p>
    @endif
@endsection
